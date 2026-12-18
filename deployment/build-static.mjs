import { cp, mkdir, readdir, readFile, rm, writeFile } from 'node:fs/promises';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { transform } from 'esbuild';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const output = join(root, 'dist');

// Rebuild only this project's generated directory, never a caller-supplied path.
if (dirname(output) !== root || output === root) throw new Error('Unsafe output directory');
await rm(output, { recursive: true, force: true });
await mkdir(output);

// Explicit allowlist: PHP source, environment files and databases stay private.
await cp(join(root, 'public/assets'), join(output, 'assets'), { recursive: true });
await cp(join(root, 'public/robots.txt'), join(output, 'robots.txt'));
await cp(join(root, 'public/assets/images/favicon.ico'), join(output, 'favicon.ico'));

let count = 0;
async function minify(directory) {
    for (const entry of await readdir(directory, { withFileTypes: true })) {
        const path = join(directory, entry.name);
        if (entry.isDirectory()) {
            await minify(path);
        } else if (/\.(css|js)$/.test(entry.name)) {
            const loader = entry.name.endsWith('.css') ? 'css' : 'js';
            const result = await transform(await readFile(path, 'utf8'), {
                loader, minify: true, legalComments: 'inline',
            });
            await writeFile(path, result.code);
            count++;
        }
    }
}
await minify(join(output, 'assets'));
console.log(`Published static assets; minified ${count} stylesheets and scripts.`);
