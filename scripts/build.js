const fs = require('fs');
const path = require('path');

const srcDir = path.join(__dirname, '../src');
const buildsDir = path.join(__dirname, '../builds');

console.log('🔨 Building Pulse Yoast SEO REST Updater plugin...');

// Ensure builds directory exists
if (!fs.existsSync(buildsDir)) {
    fs.mkdirSync(buildsDir, { recursive: true });
    console.log('✅ Created builds directory');
}

// Copy plugin.php
const pluginSrc = path.join(srcDir, 'plugin.php');
const pluginDest = path.join(buildsDir, 'yoast-seo-rest-api-bridge.php');
fs.copyFileSync(pluginSrc, pluginDest);
console.log('✅ Copied plugin.php');

// Copy includes directory
const includesSrc = path.join(srcDir, 'includes');
const includesDest = path.join(buildsDir, 'includes');
if (fs.existsSync(includesSrc)) {
    if (fs.existsSync(includesDest)) {
        fs.rmSync(includesDest, { recursive: true });
    }
    fs.cpSync(includesSrc, includesDest, { recursive: true });
    console.log('✅ Copied includes directory');
}

// Copy languages directory
const languagesSrc = path.join(srcDir, 'languages');
const languagesDest = path.join(buildsDir, 'languages');
if (fs.existsSync(languagesSrc)) {
    if (fs.existsSync(languagesDest)) {
        fs.rmSync(languagesDest, { recursive: true });
    }
    fs.cpSync(languagesSrc, languagesDest, { recursive: true });
    console.log('✅ Copied languages directory');
}

// Copy readme.txt
const readmeSrc = path.join(srcDir, 'readme.txt');
const readmeDest = path.join(buildsDir, 'readme.txt');
if (fs.existsSync(readmeSrc)) {
    fs.copyFileSync(readmeSrc, readmeDest);
    console.log('✅ Copied readme.txt');
}

console.log('\n🎉 Build completed successfully!');
console.log(`📁 Output directory: ${buildsDir}`);
