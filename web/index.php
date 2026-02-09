const express = require('express');
const { Client } = require('pg');
const app = express();
const port = 3000;

const client = new Client({
  host: process.env.DB_HOST,
  user: process.env.DB_USER,
  password: process.env.DB_PASSWORD,
  database: process.env.DB_NAME
});

app.get('/', (req, res) => res.send('¡Web + DB en Docker Compose! 🎉'));
app.get('/db', async (req, res) => {
  try {
    await client.connect();
    const result = await client.query('SELECT NOW() AS now');
    await client.end();
    res.json(result.rows[0]);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

app.listen(port, () => console.log(`Web corriendo en puerto ${port}`));
