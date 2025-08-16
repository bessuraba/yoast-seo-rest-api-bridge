const fs = require('fs');
const path = require('path');
const archiver = require('archiver');

const packageJson = require('../package.json');
const pluginName = 'pulse-yoast-seo-rest-updater';
const version = packageJson.version;
const buildDir = path.join(__dirname, '../builds');
const outputDir = path.join(__dirname, '../builds');
const zipFileName = `${pluginName}-${version}.zip`;
const zipPath = path.join(outputDir, zipFileName);

// Ensure builds directory exists
if (!fs.existsSync(buildDir)) {
  console.error('Builds directory does not exist. Run "npm run build" first.');
  process.exit(1);
}

// Create a file to stream archive data to
const output = fs.createWriteStream(zipPath);
const archive = archiver('zip', {
  zlib: { level: 9 } // Sets the compression level
});

// Listen for all archive data to be written
output.on('close', () => {
  const sizeInMB = (archive.pointer() / 1024 / 1024).toFixed(2);
  console.log(`✅ Plugin packaged successfully!`);
  console.log(`📦 File: ${zipFileName}`);
  console.log(`📏 Size: ${sizeInMB} MB`);
  console.log(`📍 Location: ${zipPath}`);
});

// Good practice to catch warnings (ie stat failures and other non-blocking errors)
archive.on('warning', (err) => {
  if (err.code === 'ENOENT') {
    console.warn('Warning:', err);
  } else {
    throw err;
  }
});

// Good practice to catch this error explicitly
archive.on('error', (err) => {
  throw err;
});

// Pipe archive data to the file
archive.pipe(output);

// Add the entire builds directory to the archive
archive.directory(buildDir, pluginName);

// Finalize the archive (ie we are done appending files but streams have to finish)
archive.finalize();
