
require("dotenv").config();

const express = require("express");
const cors = require("cors");
const db = require("./src/config/database");
const routes = require("./src/routes");

const app = express();

app.use(cors({
    origin: true,
    credentials: true
}));

app.use(express.json());
app.use(express.urlencoded({ extended: true }));

app.get("/", (req, res) => {
    res.json({
        success: true,
        message: "API Studio Fotografi aktif."
    });
});

app.use("/api", routes);

const PORT = process.env.PORT || 5000;

async function startServer() {
    try {
        await db.query("SELECT 1");

        console.log("Koneksi database berhasil.");

        app.listen(PORT, () => {
            console.log(`Server berjalan di http://localhost:${PORT}`);
        });
    } catch (error) {
        console.error("Koneksi database gagal:", error.message);
        process.exit(1);
    }
}

startServer();
