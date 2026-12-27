const express = require('express');
const path = require('path');
const app = express();
const PORT = 80;


app.use(express.static(path.join(__dirname, 'pizza')));

app.listen(PORT, () => {
    console.log(`http://localhost:${PORT}`);
});
