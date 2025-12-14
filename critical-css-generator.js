const puppeteer = require('puppeteer');
const critical = require('critical');

async function generateCriticalCSS() {
  const browser = await puppeteer.launch({
    args: ['--no-sandbox', '--disable-setuid-sandbox']
  });
  
  try {
    const criticalCSS = await critical.generate({
      base: './',
      src: 'https://airporttransferberlin.com',
      width: 360,
      height: 640,
      penthouse: {
        forceInclude: [
          '.site-header',
          '.main-title',
          '.booking-form',
          '.site-footer'
        ]
      },
      dimensions: [{
        width: 360,
        height: 640,
        deviceScaleFactor: 2
      }]
    });
    
    return criticalCSS;
  } finally {
    await browser.close();
  }
}

module.exports = { generateCriticalCSS };