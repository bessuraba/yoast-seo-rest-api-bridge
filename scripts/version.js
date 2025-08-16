const fs = require('fs');
const path = require('path');

const packageJsonPath = path.join(__dirname, '../package.json');
const pluginPath = path.join(__dirname, '../src/plugin.php');
const readmePath = path.join(__dirname, '../src/readme.txt');
const mainReadmePath = path.join(__dirname, '../README.md');

// Read current package.json
function readPackageJson() {
    const content = fs.readFileSync(packageJsonPath, 'utf8');
    return JSON.parse(content);
}

// Write package.json
function writePackageJson(data) {
    fs.writeFileSync(packageJsonPath, JSON.stringify(data, null, 2) + '\n');
}

// Update version in PHP file
function updatePluginVersion(newVersion) {
    let content = fs.readFileSync(pluginPath, 'utf8');
    
    // Update plugin header version
    content = content.replace(
        /Version: \d+\.\d+\.\d+/,
        `Version: ${newVersion}`
    );
    
    // Update constant definition
    content = content.replace(
        /define\('YOAST_REST_API_BRIDGE_VERSION', '\d+\.\d+\.\d+'\);/,
        `define('YOAST_REST_API_BRIDGE_VERSION', '${newVersion}');`
    );
    
    fs.writeFileSync(pluginPath, content);
    console.log(`✅ Updated plugin.php to version ${newVersion}`);
}

// Update version in WordPress readme
function updateWordPressReadme(newVersion) {
    let content = fs.readFileSync(readmePath, 'utf8');
    
    // Update stable tag
    content = content.replace(
        /Stable tag: \d+\.\d+\.\d+/,
        `Stable tag: ${newVersion}`
    );
    
    fs.writeFileSync(readmePath, content);
    console.log(`✅ Updated readme.txt to version ${newVersion}`);
}

// Update version in main README
function updateMainReadme(newVersion) {
    let content = fs.readFileSync(mainReadmePath, 'utf8');
    
    // Update version in description
    content = content.replace(
        /version: \d+\.\d+\.\d+/gi,
        `version: ${newVersion}`
    );
    
    // Update changelog section
    const changelogRegex = /## Changelog\s*\n\s*### \d+\.\d+\.\d+/;
    if (changelogRegex.test(content)) {
        content = content.replace(
            /### \d+\.\d+\.\d+/,
            `### ${newVersion}`
        );
    }
    
    fs.writeFileSync(mainReadmePath, content);
    console.log(`✅ Updated README.md to version ${newVersion}`);
}

// Parse version string and increment
function incrementVersion(currentVersion, type) {
    const parts = currentVersion.split('.').map(Number);
    
    switch (type) {
        case 'patch':
            parts[2]++;
            break;
        case 'minor':
            parts[1]++;
            parts[2] = 0;
            break;
        case 'major':
            parts[0]++;
            parts[1] = 0;
            parts[2] = 0;
            break;
        default:
            throw new Error(`Invalid version type: ${type}`);
    }
    
    return parts.join('.');
}

// Main version update function
function updateVersion(type) {
    try {
        const packageJson = readPackageJson();
        const currentVersion = packageJson.version;
        const newVersion = incrementVersion(currentVersion, type);
        
        console.log(`🔄 Updating version from ${currentVersion} to ${newVersion}...`);
        
        // Update package.json
        packageJson.version = newVersion;
        writePackageJson(packageJson);
        console.log(`✅ Updated package.json to version ${newVersion}`);
        
        // Update all other files
        updatePluginVersion(newVersion);
        updateWordPressReadme(newVersion);
        updateMainReadme(newVersion);
        
        console.log(`\n🎉 Successfully updated to version ${newVersion}!`);
        console.log(`📝 Don't forget to commit your changes:`);
        console.log(`   git add .`);
        console.log(`   git commit -m "Bump version to ${newVersion}"`);
        console.log(`   git tag v${newVersion}`);
        
        return newVersion;
        
    } catch (error) {
        console.error('❌ Error updating version:', error.message);
        process.exit(1);
    }
}

// Get command line arguments
const args = process.argv.slice(2);
const command = args[0];

if (!command) {
    console.log('📖 Version Management Commands:');
    console.log('');
    console.log('  npm run version:patch  # Increment patch version (1.2.0 → 1.2.1)');
    console.log('  npm run version:minor  # Increment minor version (1.2.0 → 1.3.0)');
    console.log('  npm run version:major  # Increment major version (1.2.0 → 2.0.0)');
    console.log('  npm run version:set    # Set specific version (npm run version:set 2.1.0)');
    console.log('');
    console.log('📝 Examples:');
    console.log('  npm run version:patch');
    console.log('  npm run version:minor');
    console.log('  npm run version:major');
    console.log('  npm run version:set 2.1.0');
    process.exit(0);
}

if (command === 'set' && args[1]) {
    // Set specific version
    const newVersion = args[1];
    if (!/^\d+\.\d+\.\d+$/.test(newVersion)) {
        console.error('❌ Invalid version format. Use semantic versioning (e.g., 1.2.3)');
        process.exit(1);
    }
    
    try {
        const packageJson = readPackageJson();
        const currentVersion = packageJson.version;
        
        console.log(`🔄 Setting version from ${currentVersion} to ${newVersion}...`);
        
        // Update package.json
        packageJson.version = newVersion;
        writePackageJson(packageJson);
        console.log(`✅ Updated package.json to version ${newVersion}`);
        
        // Update all other files
        updatePluginVersion(newVersion);
        updateWordPressReadme(newVersion);
        updateMainReadme(newVersion);
        
        console.log(`\n🎉 Successfully set version to ${newVersion}!`);
        
    } catch (error) {
        console.error('❌ Error setting version:', error.message);
        process.exit(1);
    }
} else if (['patch', 'minor', 'major'].includes(command)) {
    // Increment version
    updateVersion(command);
} else {
    console.error('❌ Invalid command. Use: patch, minor, major, or set');
    process.exit(1);
}
