import { cp, mkdir } from 'node:fs/promises';

// Publish only public assets. PHP source and application configuration stay
// inside the serverless function and are never served as static downloads.
await mkdir('dist', { recursive: true });
await cp('public/assets', 'dist/assets', { recursive: true });
await cp('public/build', 'dist/build', { recursive: true });
await cp('public/robots.txt', 'dist/robots.txt');
