const fs = require('fs');
const path = require('path');

// Read the App.vue file
const appVuePath = path.join(__dirname, 'resources/js/components/App.vue');
let content = fs.readFileSync(appVuePath, 'utf8');

// Replace all instances of window.Laravel.csrfToken with the proper CSRF token getter
content = content.replace(/window\.Laravel\.csrfToken/g, "document.querySelector('meta[name=\"csrf-token\"]')?.getAttribute('content') || ''");

// Write the file back
fs.writeFileSync(appVuePath, content);

console.log('✅ Fixed CSRF token references in App.vue');
