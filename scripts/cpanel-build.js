const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');

console.log('=========================================');
console.log('🚀 Building static Next.js app for cPanel...');
console.log('=========================================');

function fixNestedAssetPaths(dir, depth = 0) {
  const entries = fs.readdirSync(dir, { withFileTypes: true });
  for (const entry of entries) {
    const fullPath = path.join(dir, entry.name);
    if (entry.isDirectory()) {
      if (entry.name !== '_next') {
        fixNestedAssetPaths(fullPath, depth + 1);
      }
    } else if (entry.isFile() && entry.name.endsWith('.html') && depth > 0) {
      const prefix = '../'.repeat(depth);
      let html = fs.readFileSync(fullPath, 'utf8');
      html = html.replace(/\.\/_next\//g, `${prefix}_next/`);
      fs.writeFileSync(fullPath, html, 'utf8');
    }
  }
}

try {
  execSync('npx next build', { stdio: 'inherit' });

  const rootDir = path.join(__dirname, '..');
  const outDir = path.join(rootDir, 'out');

  if (fs.existsSync(outDir)) {
    console.log('-> Adjusting asset paths for nested static routes...');
    fixNestedAssetPaths(outDir);

    console.log('-> Copying static files to main folder...');
    const rootNextDir = path.join(rootDir, '_next');
    if (fs.existsSync(rootNextDir)) {
      fs.rmSync(rootNextDir, { recursive: true, force: true });
    }

    for (const entry of fs.readdirSync(outDir)) {
      const src = path.join(outDir, entry);
      const dest = path.join(rootDir, entry);
      fs.cpSync(src, dest, { recursive: true, force: true });
    }

    try {
      fs.rmSync(outDir, { recursive: true, force: true, maxRetries: 5, retryDelay: 200 });
    } catch (e) {
      console.warn('-> Note: Could not remove temporary "out" folder (locked by Windows), continuing...');
    }
  }

  const nextDir = path.join(rootDir, '.next');
  if (fs.existsSync(nextDir)) {
    try {
      fs.rmSync(nextDir, { recursive: true, force: true, maxRetries: 5, retryDelay: 200 });
    } catch (e) {
      console.warn('-> Note: Could not remove temporary ".next" folder (locked by Windows), continuing...');
    }
  }

  console.log('\n✅ STATIC BUILD COMPLETE!');
  console.log('=========================================');
  console.log('The static site is now ready directly in the main folder.');
  console.log('=========================================');
} catch (error) {
  console.error('❌ Build failed:', error.message);
  process.exit(1);
}
