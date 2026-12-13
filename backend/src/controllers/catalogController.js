
const db = require("../config/database");

// GET /api/studios
exports.getStudios = async (req, res) => {
    try {
        const [rows] = await db.query(`
            SELECT id, name, slug, city, address,
                   description, whatsapp, logo, status
            FROM studios
            WHERE status = 'active'
            ORDER BY id DESC
        `);

        res.json({ success: true, data: rows });
    } catch (error) {
        console.error("Error mengambil studio:", error);
        res.status(500).json({
            success: false,
            message: "Gagal mengambil data studio."
        });
    }
};

// GET /api/services
exports.getServices = async (req, res) => {
    try {
        const [rows] = await db.query(`
            SELECT id, name, category, description, image,
                   price, duration_hours, status, studio_id
            FROM photography_services
            WHERE status = 'active'
            ORDER BY id DESC
        `);

        res.json({ success: true, data: rows });
    } catch (error) {
        console.error("Error mengambil layanan:", error);
        res.status(500).json({
            success: false,
            message: "Gagal mengambil data layanan."
        });
    }
};

// GET /api/equipment
exports.getEquipment = async (req, res) => {
    try {
        const [rows] = await db.query(`
            SELECT id, name, brand, specification, image,
                   rental_price_per_day, stock, \`condition\`, studio_id
            FROM equipment
            WHERE stock > 0
              AND \`condition\` = 'good'
            ORDER BY name ASC
        `);

        res.json({ success: true, data: rows });
    } catch (error) {
        console.error("Error mengambil peralatan:", error);
        res.status(500).json({
            success: false,
            message: "Gagal mengambil data peralatan."
        });
    }
};
