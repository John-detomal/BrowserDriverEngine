import express from 'express';
import puppeteerExtra from 'puppeteer-extra';
import StealthPlugin from 'puppeteer-extra-plugin-stealth';

puppeteerExtra.use(StealthPlugin());

const app = express();
app.use(express.json());

let Browser;

async function getBrowser(proxy) {
  if (!Browser) {
    Browser = await puppeteerExtra.launch({
      headless: true,
      args: [
        '--no-sandbox',
        '--disable-setuid-sandbox',
        '--disable-dev-shm-usage',
        ...(proxy ? [`--proxy-server=socks5://${proxy}`] : []),
      ],
    });
  }
  return Browser;
}

app.post('/fetch', async (req, res) => {
  const { url, userAgent, proxy } = req.body;

  try {
    const Browser = await getBrowser(proxy);
    const page = await Browser.newPage();

    if (userAgent) {
      await page.setUserAgent(userAgent);
    }

    const response = await page.goto(url, {
      waitUntil: 'domcontentloaded',
      timeout: 30000,
    });

    const html = await page.content();
    await page.close();
    res.json({
      status: response?.status() || 0,
      content: html,
    });
  } catch (err) {
    res.status(500).json({
      error: err.message,
    });
  }
});

app.listen(3000, () => {
  console.log('Scraper Engine running on :3000');
});
