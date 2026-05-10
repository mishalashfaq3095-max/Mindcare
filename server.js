const express = require('express');
const mysql = require('mysql');
const cors = require('cors');

const app = express();
app.use(express.json());
app.use(cors());

const db = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: '',
    database: 'mental_health'
});

db.connect(err => {
    if (err) throw err;
    console.log("Database Connected!");
});

// Register User
app.post('/register', (req, res) => {
    const { username, email, password } = req.body;
    let sql = `INSERT INTO users (username, email, password) VALUES ('${username}', '${email}', '${password}')`;
    db.query(sql, (err, result) => {
        if (err) throw err;
        res.send("User Registered");
    });
});

app.listen(3000, () => console.log("Server running on port 3000"));
