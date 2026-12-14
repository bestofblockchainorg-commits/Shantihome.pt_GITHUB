import { spawnSync } from "node:child_process";
import { cp, mkdir, readdir, readFile, rm, stat, writeFile } from "node:fs/promises";
import path from "node:path";
import { fileURLToPath } from "node:url";

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const out = path.join(root, "dist");
const excludedDirs = new Set([".git", ".github", ".codex", ".agents", "node_modules", "dist", "work", "outputs", "yoga_app", "fpdf"]);
const staticExts = new Set([".html", ".htm", ".css", ".js", ".mjs", ".png", ".jpg", ".jpeg", ".webp", ".gif", ".avif", ".ico", ".svg", ".pdf", ".json", ".xml", ".txt", ".webmanifest", ".woff", ".woff2", ".ttf", ".eot", ".bmp"]);
const phpRunner = '$source = $argv[1]; $route = $argv[2]; $_GET = []; $_POST = []; $_COOKIE = []; $_SERVER["REQUEST_METHOD"] = "GET"; $_SERVER["REQUEST_URI"] = "/" . $route; $_SERVER["PHP_SELF"] = "/" . $route; $_SERVER["SCRIPT_NAME"] = "/" . $route; $_SERVER["SCRIPT_FILENAME"] = $source; $_SERVER["DOCUMENT_ROOT"] = getcwd(); ob_start(); include $source; echo ob_get_clean();';

await rm(out, { recursive: true, force: true });
await mkdir(out, { recursive: true });
let copied = 0;
async function copyStatic(dir = root) {
  for (const entry of await readdir(dir, { withFileTypes: true })) {
    const absolute = path.join(dir, entry.name);
    const relative = path.relative(root, absolute);
    if (entry.isDirectory()) {
      if (excludedDirs.has(entry.name) || entry.name.startsWith(".")) continue;
      await copyStatic(absolute);
      continue;
    }
    const ext = path.extname(entry.name).toLowerCase();
    if (entry.name === ".DS_Store" || entry.name.endsWith("~") || ext === ".php" || ext === ".kra" || ext === ".scss" || ext === ".map") continue;
    if (!staticExts.has(ext) && entry.name !== "CNAME") continue;
    if (relative === "reviews_test.html") continue;
    const target = path.join(out, relative);
    await mkdir(path.dirname(target), { recursive: true });
    await cp(absolute, target);
    copied++;
  }
}
await copyStatic();

const redirects = new Map([
  ["schedule.php", "index.html#schedule"],
  ["thai-yoga-massage-madeira.php", "thai-yoga-massage-madeira_en.html"],
]);
let rendered = 0;
for (const entry of await readdir(root, { withFileTypes: true })) {
  if (!entry.isFile() || !entry.name.endsWith(".php")) continue;
  const sourcePath = path.join(root, entry.name);
  const source = await readFile(sourcePath, "utf8");
  const isDocument = /<!doctype\s+html|<html\b/i.test(source);
  const hasPageTemplate = source.includes("pages/") && /include|require/i.test(source);
  const redirectMatch = source.match(/header\s*\(\s*["']Location:\s*([^"']+)["']/i);
  if (!isDocument && !hasPageTemplate && !redirectMatch && !redirects.has(entry.name)) continue;

  const route = entry.name.replace(/\.php$/i, ".html");
  let html;
  const target = redirects.get(entry.name) || redirectMatch?.[1];
  if (target) {
    const normalized = target.replace(/^https?:\/\/shantihome\.pt\/?/i, "").replace(/^yoga\//i, "") || "index.html";
    html = '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta http-equiv="refresh" content="0;url=' + normalized + '"><title>Page moved</title></head><body><p>This page moved. <a href="' + normalized + '">Continue</a>.</p></body></html>';
  } else {
    const result = spawnSync("php", ["-d", "display_errors=0", "-d", "log_errors=0", "-r", phpRunner, sourcePath, route], { cwd: root, encoding: "utf8", maxBuffer: 20 * 1024 * 1024 });
    if (result.error || result.status !== 0) {
      throw new Error("Could not render " + entry.name + ": " + (result.error?.message || result.stderr || "PHP exited with status " + result.status));
    }
    html = result.stdout || "";
    if (!/<html\b/i.test(html)) continue;
  }
  const targetPath = path.join(out, route);
  await mkdir(path.dirname(targetPath), { recursive: true });
  await writeFile(targetPath, html, "utf8");
  rendered++;
}

function relativeTarget(fromFile, target) {
  let value = target;
  let suffix = "";
  const split = value.search(/[?#]/);
  if (split >= 0) { suffix = value.slice(split); value = value.slice(0, split); }
  if (/^(mailto:|tel:|javascript:|data:|blob:)/i.test(value)) return target;
  if (/^(?:https?:)?\/\//i.test(value)) {
    if (!/^https?:\/\/(?:www\.)?shantihome\.pt(?:\/|$)/i.test(value)) return target;
    value = value.replace(/^https?:\/\/(?:www\.)?shantihome\.pt/i, "");
  }
  if (value.startsWith("/")) value = value.replace(/^\/+/, "");
  value = value.replace(/^yoga\//i, "");
  if (!value) value = "index.html";
  value = value.replace(/\.php(?=($|[?#]))/i, ".html");
  const rel = path.posix.relative(path.posix.dirname(fromFile), value) || path.posix.basename(value);
  return rel + suffix;
}
async function rewriteTextFiles(dir = out) {
  for (const entry of await readdir(dir, { withFileTypes: true })) {
    const absolute = path.join(dir, entry.name);
    const relative = path.relative(out, absolute).split(path.sep).join("/");
    if (entry.isDirectory()) { await rewriteTextFiles(absolute); continue; }
    const ext = path.extname(entry.name).toLowerCase();
    if (![".html", ".htm", ".css", ".js", ".mjs", ".xml", ".txt"].includes(ext)) continue;
    let text = await readFile(absolute, "utf8");
    if ([".html", ".htm", ".css"].includes(ext)) {
      text = text.replace(/\b(href|src|action|poster)\s*=\s*(["'])(.*?)\2/gi, (whole, attr, quote, value) => attr + "=" + quote + relativeTarget(relative, value) + quote);
      text = text.replace(/url\(\s*(["']?)(.*?)\1\s*\)/gi, (whole, quote, value) => "url(" + quote + relativeTarget(relative, value) + quote + ")");
    }
    text = text.replace(/\.php(?=($|[?#"'\s<>]))/gi, ".html");
    if ([".html", ".htm"].includes(ext)) {
      const scriptPath = path.posix.relative(path.posix.dirname(relative), "assetsjs/static-pages.js") || "assetsjs/static-pages.js";
      const scriptTag = '<script src="' + scriptPath + '" defer></script>';
      if (!text.includes("static-pages.js")) text = text.includes("</body>") ? text.replace("</body>", scriptTag + "\n</body>") : text + "\n" + scriptTag;
    }
    await writeFile(absolute, text, "utf8");
  }
}
await rewriteTextFiles();

async function listFiles(dir, found = []) {
  for (const entry of await readdir(dir, { withFileTypes: true })) {
    const absolute = path.join(dir, entry.name);
    if (entry.isDirectory()) await listFiles(absolute, found);
    else found.push(absolute);
  }
  return found;
}
const textFiles = (await listFiles(out)).filter(file => /\.(html?|css|js|mjs|xml|txt)$/i.test(file));
if (textFiles.length === 0) throw new Error("No HTML, CSS, or JS text files found for asset-reference scanning.");
const searchable = (await Promise.all(textFiles.map(file => readFile(file, "utf8")))).join("\n").toLowerCase();
let prunedImages = 0;
let bytesSaved = 0;
for (const file of await listFiles(path.join(out, "assets", "img"))) {
  const name = path.basename(file).toLowerCase();
  if (searchable.includes(name)) continue;
  bytesSaved += (await stat(file)).size;
  await rm(file);
  prunedImages++;
}
console.log("Removed " + prunedImages + " unreferenced images (" + (bytesSaved / 1024 / 1024).toFixed(1) + " MiB).");
await writeFile(path.join(out, ".nojekyll"), "");
await writeFile(path.join(out, "404.html"), '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Page not found</title><link rel="stylesheet" href="css/styles.css"></head><body><main class="container py-5"><h1>Page not found</h1><p>The page may have moved.</p><a href="index.html">Return to the home page</a></main></body></html>');
console.log("Prepared static Pages output: " + rendered + " rendered PHP pages; " + copied + " static resources copied. PHP sources and the yoga_app backend are not included.");
