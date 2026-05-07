const fs = require('fs');
const https = require('https');

https.get('https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.rings.min.js', (res) => {
  let data = '';
  res.on('data', (c) => data += c);
  res.on('end', () => {
    // The site's primary color is #0b62db (logo blue)
    // Use only blue family: dark navy, mid blue, primary blue, lighter blue
    // 0x020b1e = very dark navy (matches site bg feel)
    // 0x051a4a = dark navy blue
    // 0x083080 = deeper blue
    // 0x0b62db = primary site blue
    // 0x1a7fff = slightly lighter blue
    // 0x3d8ef0 = light blue
    let patched = data.replace(
      /this\.prototype\.colors=\[[0-9,]+\]/,
      "this.prototype.colors=[0x0b62db,0x083080,0x051a4a,0x1a7fff,0x3d8ef0,0x0b62db,0x083080,0x0b62db,0x051a4a,0x1a7fff,0x3d8ef0,0x083080,0x051a4a]"
    );
    if (!fs.existsSync('public/js')) {
      fs.mkdirSync('public/js', { recursive: true });
    }
    fs.writeFileSync('public/js/vanta.rings.min.js', patched);
    console.log("Script patched and saved to public/js/vanta.rings.min.js");
  });
});
