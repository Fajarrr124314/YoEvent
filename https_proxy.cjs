const https = require('https');
const http = require('http');
const fs = require('fs');
const path = require('path');

const options = {
    key: fs.readFileSync(path.join(__dirname, 'key.pem')),
    cert: fs.readFileSync(path.join(__dirname, 'cert.pem'))
};

const server = https.createServer(options, (req, res) => {
    const proxyReq = http.request({
        host: '127.0.0.1',
        port: 8000,
        path: req.url,
        method: req.method,
        headers: {
            ...req.headers,
            host: req.headers.host,
            'x-forwarded-proto': 'https',
            'x-forwarded-port': '8443',
            'x-forwarded-host': req.headers.host,
            'x-forwarded-for': req.socket.remoteAddress
        }
    }, (proxyRes) => {
        res.writeHead(proxyRes.statusCode, proxyRes.headers);
        proxyRes.pipe(res);
    });

    proxyReq.on('error', (err) => {
        res.writeHead(502, { 'Content-Type': 'text/plain' });
        res.end('Bad Gateway: ' + err.message);
    });

    req.pipe(proxyReq);
});

server.listen(8443, '0.0.0.0', () => {
    console.log('Local HTTPS Proxy running on https://192.168.83.175:8443 -> http://127.0.0.1:8000');
});

