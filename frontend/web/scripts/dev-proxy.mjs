// Puts this app and a local Drupal site on one address, as a real site's web server does.
// SITE=http://localhost:8080 npm run proxy   then open http://localhost:4000/app
import http from 'node:http'

const site = new URL(process.env.SITE ?? 'http://localhost:8080')
const app = new URL(process.env.APP ?? 'http://localhost:3000')
const port = Number(process.env.PORT ?? 4000)

http
  .createServer((request, response) => {
    const to = /^\/app(?:[/?]|$)/.test(request.url) ? app : site
    const onward = http.request(
      { host: to.hostname, port: to.port, path: request.url, method: request.method, headers: request.headers },
      (answer) => {
        response.writeHead(answer.statusCode, answer.headers)
        answer.pipe(response)
      },
    )
    onward.on('error', () => response.writeHead(502).end(`${to.origin} is not running`))
    request.pipe(onward)
  })
  .listen(port, () => console.log(`http://localhost:${port}/app`))
