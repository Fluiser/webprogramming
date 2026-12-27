const express = require('express');
const path = require('path');
const app = express();
const PORT = 80;


app.use(express.static(path.join(__dirname, 'public')));

app.listen(PORT, () => {
    console.log(`http://localhost:${PORT}`);
});

const cheerio = require('cheerio');

async function checkSEO(url) {
    const response = await fetch(url);
    const html = await response.text();
    const $ = cheerio.load(html);

    const title = $('title').text();
    const description = $('meta[name="description"]').attr('content');
    const h1 = $('h1');
    const canonical = $('link[rel="canonical"]').attr('href');
    const robots = $('meta[name="robots"]').attr('content');

    console.log('\nSEO CHECK:', url);
    console.log('HTTP Status:', response.status);
    console.log('Title:', title || 'MISSING');
    console.log('Title length:', title.length);
    console.log('Description:', description || 'MISSING');
    console.log('H1 count:', h1.length);
    console.log('Canonical:', canonical || 'MISSING');
    console.log('Robots:', robots || 'Not specified');

    console.log('\nImages without alt:',
        $('img').filter((i, el) => !$(el).attr('alt')).length
    );

    console.log('Links:', $('a').length);
}

checkSEO('http://localhost');