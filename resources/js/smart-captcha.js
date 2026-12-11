const sdkUrl = 'https://smartcaptcha.cloud.yandex.ru/captcha.js?render=onload'
const readyCallback = '__tigusigalpaSmartCaptchaReady'
let sdkPromise
let listeningForRequests = false
const forms = new WeakMap()
const pendingForms = new Map()

function loadSdk() {
    if (window.smartCaptcha?.render) return Promise.resolve(window.smartCaptcha)

    sdkPromise ??= new Promise((resolve, reject) => {
        const script = document.createElement('script')
        script.src = sdkUrl + '&onload=' + readyCallback
        script.async = true

        const cleanup = () => {
            clearTimeout(timeout)
            delete window[readyCallback]
        }

        const fail = () => {
            cleanup()
            script.remove()
            reject(new Error('SmartCaptcha SDK could not be loaded'))
        }

        const ready = () => {
            if (!window.smartCaptcha?.render) return
            cleanup()
            resolve(window.smartCaptcha)
        }

        const timeout = setTimeout(fail, 15000)
        window[readyCallback] = ready
        script.addEventListener('load', ready, { once: true })
        script.addEventListener('error', fail, { once: true })
        document.head.append(script)
    }).catch((error) => {
        sdkPromise = undefined
        throw error
    })

    return sdkPromise
}

function watchRequests() {
    if (listeningForRequests || !window.Livewire) return
    listeningForRequests = true

    const finish = (id, methods, register) => {
        for (const form of pendingForms.get(id) ?? []) {
            if (methods.includes(form.method)) register(() => form.complete())
        }
    }

    if (typeof window.Livewire.interceptAction === 'function') {
        window.Livewire.interceptAction(({ action, onFinish }) => {
            finish(action.component.id, [action.name], onFinish)
        })
    } else {
        window.Livewire.hook('commit', ({ component, commit, succeed, fail }) => {
            finish(component.id, commit.calls.map(({ method }) => method), (callback) => {
                succeed(callback)
                fail(callback)
            })
        })
    }
}

function joinForm(element, componentId, widget) {
    const form = element.closest('form')
    if (!form) return () => {}

    const directive = Array.from(form.attributes).find(({ name }) => (
        name === 'wire:submit' || name.startsWith('wire:submit.')
    ))
    const method = directive?.value.trim().match(/^([\w$]+)(?:\(|$)/)?.[1]
    if (!method) return () => {}

    let group = forms.get(form)
    if (!group) {
        group = createFormGroup(form, componentId, method)
        forms.set(form, group)
    }

    group.widgets.add(widget)

    return () => {
        group.widgets.delete(widget)
        if (group.widgets.size > 0) return

        group.complete()
        form.removeEventListener('submit', group.submit, true)
        forms.delete(form)
    }
}

function createFormGroup(form, componentId, method) {
    const widgets = new Set()
    let pending = false
    let resuming = false
    let waitingForRequest = false

    const group = {
        widgets,
        method,
        complete() {
            const groups = pendingForms.get(componentId)
            groups?.delete(group)
            if (groups?.size === 0) pendingForms.delete(componentId)

            if (pending) widgets.forEach((widget) => widget.reset())
            pending = false
            waitingForRequest = false
        },
        async submit(event) {
            if (resuming) {
                waitingForRequest = true
                return
            }

            if (pending) {
                event.preventDefault()
                event.stopImmediatePropagation()
                return
            }

            watchRequests()
            if (!pendingForms.has(componentId)) pendingForms.set(componentId, new Set())
            pendingForms.get(componentId).add(group)
            pending = true

            const invisible = [...widgets].filter((widget) => widget.options.invisible)
            if (invisible.length === 0) return

            event.preventDefault()
            event.stopImmediatePropagation()

            for (const widget of invisible) {
                if (!await widget.challenge()) {
                    group.complete()
                    return
                }
            }

            if (!form.isConnected) {
                group.complete()
                return
            }

            resuming = true
            try {
                const submitter = event.submitter
                form.requestSubmit(submitter?.form === form ? submitter : undefined)
            } finally {
                resuming = false
                if (!waitingForRequest) group.complete()
            }
        },
    }

    form.addEventListener('submit', group.submit, true)
    return group
}

function callNamedCallback(name, argument) {
    if (!name || !/^[a-zA-Z_$][\w$]*(?:\.[a-zA-Z_$][\w$]*)*$/.test(name)) return

    const keys = name.split('.')
    const property = keys.pop()
    const receiver = keys.reduce((object, key) => object?.[key], window)
    const callback = receiver?.[property]
    if (typeof callback === 'function') callback.call(receiver, argument)
}

export default function smartCaptcha({ path, options, callbacks, hideAfterValidation }) {
    return {
        options,
        hideAfterValidation,
        loading: true,
        message: null,
        retryable: false,
        token: null,
        widget: null,
        sdk: null,
        active: true,
        subscriptions: [],
        resolveChallenge: null,
        leaveForm: null,

        init() {
            this.leaveForm = joinForm(this.$el, this.$wire.$id, this)
            const root = this.$el.closest('[wire\\:id]')
            const reset = (event) => this.reset(event)
            root?.addEventListener('yandex-captcha-reset', reset)
            this.stopListening = () => root?.removeEventListener('yandex-captcha-reset', reset)
            this.$nextTick(() => this.mount())
        },

        async mount() {
            if (!this.active || this.widget !== null) return
            this.message = null
            this.retryable = false
            this.loading = true

            try {
                const sdk = await loadSdk()
                if (!this.active || this.widget !== null) return
                this.sdk = sdk
                const settings = { ...options, callback: (token) => this.receive(token) }
                if (settings.shieldPosition === null) delete settings.shieldPosition
                this.widget = sdk.render(this.$refs.container, settings)

                const events = {
                    'token-expired': () => this.fail('expired'),
                    'network-error': () => this.fail('network', callbacks.network),
                    'javascript-error': () => this.fail('load_error', callbacks.error),
                    'challenge-hidden': () => queueMicrotask(() => {
                        if (!this.resolveChallenge || this.token) return
                        const token = sdk.getResponse(this.widget)
                        if (token) this.receive(token)
                        else this.fail('cancelled')
                    }),
                }

                for (const [event, handler] of Object.entries(events)) {
                    this.subscriptions.push(sdk.subscribe(this.widget, event, handler))
                }
            } catch {
                this.unmount()
                this.retryable = true
                this.message = 'load_error'
            } finally {
                this.loading = false
            }
        },

        receive(token) {
            if (!this.active || typeof token !== 'string' || !token || this.token === token) return
            this.token = token
            this.message = null
            this.$wire.$set(path, token, false)
            this.finishChallenge(true)
            callNamedCallback(callbacks.success, token)
        },

        challenge() {
            if (!this.active || this.resolveChallenge) return Promise.resolve(false)
            if (this.token) return Promise.resolve(true)
            if (this.widget === null) {
                if (!this.loading) this.message = 'load_error'
                return Promise.resolve(false)
            }

            this.message = null
            return new Promise((resolve) => {
                this.resolveChallenge = resolve
                try {
                    this.sdk.execute(this.widget)
                } catch {
                    this.fail('load_error', callbacks.error)
                }
            })
        },

        finishChallenge(result) {
            const resolve = this.resolveChallenge
            this.resolveChallenge = null
            resolve?.(result)
        },

        fail(message, callback) {
            this.message = message
            this.reset()
            callNamedCallback(callback)
        },

        reset(resetEvent) {
            if (resetEvent && resetEvent.detail.path !== path) return
            this.finishChallenge(false)
            if (this.token !== null) {
                this.token = null
                this.$wire.$set(path, null, false)
            }
            if (this.widget !== null) this.sdk.reset(this.widget)
        },

        unmount() {
            this.finishChallenge(false)
            this.subscriptions.splice(0).forEach((unsubscribe) => unsubscribe())
            if (this.widget !== null) this.sdk.destroy(this.widget)
            this.widget = null
        },

        destroy() {
            this.active = false
            this.leaveForm?.()
            this.stopListening?.()
            if (this.token !== null) this.$wire.$set(path, null, false)
            this.unmount()
        },
    }
}
