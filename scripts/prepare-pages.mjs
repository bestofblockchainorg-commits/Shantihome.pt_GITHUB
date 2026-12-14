/opt/homebrew/Library/Homebrew/cmd/shellenv.sh: line 27: /bin/ps: Operation not permitted
import { copyFile, mkdir, readFile, readdir, rm, stat, writeFile } from "node:fs/promises";
import path from "node:path";
import { fileURLToPath } from "node:url";

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const out = path.join(root, "dist");
const ignoredPages = new Set(["reviews_test.html"]);
const assetExtensions = /\.(?:css|js|mjs|png|jpe?g|webp|gif|avif|ico|svg|pdf|woff2?|ttf|eot|bmp|json)$/i;
const pages = (await readdir(root, { withFileTypes: true }))
  .filter(entry => entry.isFile() && entry.name.endsWith(".html") && !ignoredPages.has(entry.name))
  .map(entry => entry.name);
if (!pages.includes("index.html")) throw new Error("index.html is required at the repository root.");

await rm(out, { recursive: true, force: true });
await mkdir(out, { recursive: true });
const copied = new Set();
const cssQueue = [];
const jsQueue = [];
const missing = new Set();

for (const page of pages) {
  await copyFile(path.join(root, page), path.join(out, page));
  copied.add(page);
}
for (const name of ["robots.txt", "sitemap.xml", "llms.txt"]) {
  try { await copyFile(path.join(root, name), path.join(out, name)); copied.add(name); } catch {}
}
function cleanRef(ref, from = "") {
  ref = ref.trim();
  if (!ref || /^(?:#|data:|mailto:|tel:|javascript:|blob:|https?:|\/\/)/i.test(ref)) return null;
  try { return decodeURIComponent(new URL(ref, "https://static.invalid/" + from).pathname).replace(/^\/+/, ""); }
  catch { return null; }
}
async function addRef(ref, from = "") {
  const parsed = cleanRef(ref, from);
  if (!parsed) return;
  const rel = path.posix.normalize(parsed);
  if (rel.startsWith("../") || rel === "..") return;
  if (/\.html?$/i.test(rel)) {
    if (!pages.includes(path.posix.basename(rel)) && !copied.has(rel)) missing.add(rel);
    return;
  }
  if (!assetExtensions.test(rel) || copied.has(rel)) return;
  const source = path.join(root, rel);
  const target = path.join(out, rel);
  if (!source.startsWith(root + path.sep)) return;
  copied.add(rel);
  try {
    await stat(source);
    await mkdir(path.dirname(target), { recursive: true });
    await copyFile(source, target);
    if (/\.css$/i.test(rel)) cssQueue.push(rel);
    if (/\.(?:js|mjs)$/i.test(rel)) jsQueue.push(rel);
  } catch { missing.add(rel); }
}
const htmlAttrs = /\b(?:href|src|poster|action)\s*=\s*(["'])(.*?)\1/gi;
const cssUrls = /url\(\s*(["']?)(.*?)\1\s*\)|@import\s+["']([^"']+)["']/gi;
for (const page of pages) {
  const html = await readFile(path.join(root, page), "utf8");
  for (const match of html.matchAll(htmlAttrs)) await addRef(match[2], page);
  for (const match of html.matchAll(/url\(\s*(["']?)(.*?)\1\s*\)/gi)) await addRef(match[2], page);
}
while (cssQueue.length || jsQueue.length) {
  while (cssQueue.length) {
    const css = cssQueue.shift();
    const body = await readFile(path.join(root, css), "utf8");
    for (const match of body.matchAll(cssUrls)) await addRef(match[2] || match[3], css);
  }
  while (jsQueue.length) {
    const js = jsQueue.shift();
    const body = await readFile(path.join(root, js), "utf8");
    for (const match of body.matchAll(/["']([^"']+\.(?:png|jpe?g|webp|gif|svg|woff2?|ttf|eot)(?:[?#][^"']*)?)["']/gi)) await addRef(match[1], js);
  }
}
if (missing.size) throw new Error("Missing local pages/assets: " + [...missing].slice(0, 30).join(", "));
await writeFile(path.join(out, ".nojekyll"), "");
const output = [];
async function walk(dir, base = "") {
  for (const entry of await readdir(dir, { withFileTypes: true })) {
    const rel = path.posix.join(base, entry.name);
    if (entry.isDirectory()) await walk(path.join(dir, entry.name), rel);
    else output.push(rel);
  }
}
await walk(out);
if (output.some(file => file.toLowerCase().endsWith(".php"))) throw new Error("PHP files must never be published.");
console.log(`Prepared ${pages.length} HTML pages and ${output.length - pages.length} referenced static files.`);
