const db = require("../config/database");
const crypto = require("crypto");

exports.getBookings = async (req, res) => {
    try {
        const [rows] = await db.execute(
            `SELECT id, order_number, customer_id, type, status,
                    total_amount, scheduled_at, studio_id
             FROM orders
             WHERE customer_id = ?
             ORDER BY created_at DESC`,
            [req.user.id]
        );

        res.json({
            success: true,
            data: rows
        });
    } catch (error) {
        console.error(error);

        res.status(500).json({
            success: false,
            message: "Gagal mengambil data pemesanan."
        });
    }
};

exports.createBooking = async (req, res) => {
    const connection = await db.getConnection();

    try {
        const { service_id, scheduled_at, studio_id } = req.body;

        if (!service_id || !scheduled_at || !studio_id) {
            return res.status(422).json({
                success: false,
                message: "Layanan, jadwal, dan studio wajib diisi."
            });
        }

        await connection.beginTransaction();

        const [services] = await connection.execute(
            `SELECT id, name, price, studio_id
             FROM photography_services
             WHERE id = ?
               AND status = 'active'
             LIMIT 1`,
            [service_id]
        );

        if (services.length === 0) {
            await connection.rollback();

            return res.status(404).json({
                success: false,
                message: "Layanan tidak ditemukan."
            });
        }

        const service = services[0];

        if (Number(service.studio_id) !== Number(studio_id)) {
            await connection.rollback();

            return res.status(422).json({
                success: false,
                message: "Layanan bukan milik studio yang dipilih."
            });
        }

        const orderNumber =
            "ORD-" +
            new Date().toISOString().slice(0, 10).replaceAll("-", "") +
            "-" +
            crypto.randomBytes(2).toString("hex").toUpperCase();

        const [order] = await connection.execute(
            `INSERT INTO orders
             (order_number, customer_id, type, status, total_amount,
              scheduled_at, studio_id, created_at, updated_at)
             VALUES (?, ?, 'service', 'pending', ?, ?, ?, NOW(), NOW())`,
            [
                orderNumber,
                req.user.id,
                service.price,
                scheduled_at,
                studio_id
            ]
        );

        await connection.execute(
            `INSERT INTO order_items
             (order_id, item_type, item_id, name_snapshot,
              price_snapshot, quantity, line_total, created_at, updated_at)
             VALUES (?, 'service', ?, ?, ?, 1, ?, NOW(), NOW())`,
            [
                order.insertId,
                service.id,
                service.name,
                service.price,
                service.price
            ]
        );

        await connection.commit();

        res.status(201).json({
            success: true,
            message: "Pemesanan berhasil dibuat.",
            data: {
                id: order.insertId,
                order_number: orderNumber,
                total_amount: service.price,
                status: "pending"
            }
        });
    } catch (error) {
        await connection.rollback();
        console.error(error);

        res.status(500).json({
            success: false,
            message: "Gagal membuat pemesanan."
        });
    } finally {
        connection.release();
    }
};