// Resuelve el desafío anti-bot de InfinityFree (__test) para poder usar curl.
// Uso: node solve-cookie.js https://tu-dominio
const https = require('https');
const http = require('http');
const vm = require('vm');

const siteUrl = (process.argv[2] || '').replace(/\/$/, '');
if (!/^https?:\/\//i.test(siteUrl)) {
  console.error('Uso: node solve-cookie.js https://tu-dominio');
  process.exit(1);
}

const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';

function get(url) {
  const client = url.startsWith('https:') ? https : http;
  return new Promise((resolve, reject) => {
    client.get(url, { headers: { 'User-Agent': UA, Accept: '*/*' } }, res => {
      let body = '';
      res.on('data', c => (body += c));
      res.on('end', () => resolve(body));
    }).on('error', reject);
  });
}

(async () => {
  const page = await get(siteUrl + '/');
  if (!page.includes('slowAES.decrypt')) {
    process.exit(0); // No hay desafío; no hace falta cookie.
  }
  const aes = await get(siteUrl + '/aes.js');
  const scripts = [...page.matchAll(/<script(?:\s[^>]*)?>([\s\S]*?)<\/script>/gi)].map(m => m[1]);
  const challenge = scripts.find(s => s.includes('slowAES.decrypt'));
  if (!challenge) process.exit(0);

  let cookie = '';
  const sandbox = {
    document: {
      set cookie(v) { cookie = v; },
      get cookie() { return cookie; },
    },
    location: { href: '' },
    navigator: { userAgent: UA },
    console, Math, Date,
  };
  vm.createContext(sandbox);
  vm.runInContext(aes, sandbox);
  vm.runInContext(challenge, sandbox);

  const match = cookie.match(/__test=([^;]+)/);
  if (match) console.log(match[1]);
})().catch(err => {
  console.error(String(err));
  process.exit(1);
});
