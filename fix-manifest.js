import fs from 'fs';
import path from 'path';

const manifestPath = path.resolve('public/build/manifest.json');
if (fs.existsSync(manifestPath)) {
    const raw = fs.readFileSync(manifestPath, 'utf8');
    const manifest = JSON.parse(raw);
    const cleaned = {};
    for (const [key, value] of Object.entries(manifest)) {
        const resIdx = key.indexOf('resources/');
        const newKey = resIdx !== -1 ? key.substring(resIdx) : key;
        cleaned[newKey] = value;
        cleaned[key] = value;
    }
    fs.writeFileSync(manifestPath, JSON.stringify(cleaned, null, 2));
    console.log('Vite manifest keys normalized successfully!');
}

