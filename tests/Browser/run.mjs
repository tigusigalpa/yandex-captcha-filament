import { spawn } from 'node:child_process'
import { readFile } from 'node:fs/promises'
import { createServer } from 'node:http'
import { tmpdir } from 'node:os'

const chrome = process.env.CHROMIUM_PATH ?? 'chromium'
const html = await readFile(new URL('./widget.html', import.meta.url))
const widget = await readFile(new URL('../../resources/js/smart-captcha.js', import.meta.url))
const server = createServer((request, response) => {
    if (request.url?.startsWith('/?livewire=')) {
        response.writeHead(200, { 'Content-Type': 'text/html' }).end(html)
    } else if (request.url === '/smart-captcha.js') {
        response.writeHead(200, { 'Content-Type': 'text/javascript' }).end(widget)
    } else {
        response.writeHead(404).end()
    }
})

try {
    await new Promise((resolve) => server.listen(0, '127.0.0.1', resolve))
    for (const livewire of [3, 4]) {
        const url = 'http://127.0.0.1:' + server.address().port + '/?livewire=' + livewire
        const child = spawn(chrome, [
            '--headless', '--no-sandbox', '--disable-gpu', '--disable-background-networking',
            '--disable-extensions', '--no-first-run', '--dump-dom', '--virtual-time-budget=15000', url,
        ], { cwd: tmpdir(), windowsHide: true })
        let stdout = ''
        let stderr = ''
        child.stdout.on('data', (data) => { stdout += data })
        child.stderr.on('data', (data) => { stderr += data })
        const timer = setTimeout(() => child.kill(), 30000)
        const status = await new Promise((resolve, reject) => {
            child.once('error', reject)
            child.once('close', resolve)
        }).finally(() => clearTimeout(timer))

        const result = stdout.match(/<output id="result">([^<]+)<\/output>/)?.[1]
        if (status !== 0 || !result?.startsWith('PASS:')) {
            throw new Error(result ?? ('Chromium did not return a result.\n' + stderr.slice(-2000)))
        }

        console.log('Livewire ' + livewire + ' fixture: ' + result)
    }
} finally {
    server.closeAllConnections()
    server.close()
}
