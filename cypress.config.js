const { defineConfig } = require("cypress");

module.exports = defineConfig({
  e2e: {
    setupNodeEvents(on, config) {
      on('before:browser:launch', (browser = {}, launchOptions) => {
        // This targets Chrome, Chromium, and Edge (but leaves Electron alone if needed)
        if (browser.family === 'chromium' && browser.name !== 'electron') {
          launchOptions.args.push('--disable-gpu');
          launchOptions.args.push('--disable-software-rasterizer');
          launchOptions.args.push('--disable-dev-shm-usage');
          launchOptions.args.push('--no-sandbox'); // Crucial for Linux sandbox/IPC clashes
        }
        return launchOptions;
      });
    },
  },
});

//npx cypress open --browser electron
