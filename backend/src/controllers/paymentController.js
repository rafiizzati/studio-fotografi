
const db = require("../config/database");
const crypto = require("crypto");

// Mengambil riwayat pembayaran milik customer
exports.getPayments = async (req, res) => {
    try {
        const [rows] = await db.execute(
            `SELECT
                p.id,
                p.order_id,
                o.order_number,
                p.payment_method,
                p.amount,
                p.status,
                p.payment_reference,
                p.paid_at,
                p.created_at
             FROM payments p
             INNER JOIN orders o ON o.id = p.order_id
             WHERE o.customer_id = ?
             ORDER BY p.created_at DESC`,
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
            message: "Gagal mengambil data pembayaran."
        });
    }
};

// Membuat pembayaran simulasi untuk pesanan customer
exports.createPayment = async (req, res) => {
    const connection = await db.getConnection();

    try {
        const { order_id, payment_method } = req.body;

        if (!order_id || !payment_method) {
            return res.status(422).json({
                success: false,
                message: "ID pesanan dan metode pembayaran wajib diisi."
            });
        }

        const allowedMethods = [
            "transfer_bank",
            "e_wallet",
            "qris"
        ];

        if (!allowedMethods.includes(payment_method)) {
            return res.status(422).json({
                success: false,
                message: "Metode pembayaran tidak valid."
            });
        }

        await connection.beginTransaction();

        const [orders] = await connection.execute(
            `SELECT id, order_number, total_amount, status
             FROM orders
             WHERE id = ? AND customer_id = ?
             LIMIT 1
             FOR UPDATE`,
            [order_id, req.user.id]
        );

        if (orders.length === 0) {
            await connection.rollback();

            return res.status(404).json({
                success: false,
                message: "Pesanan tidak ditemukan."
            });
        }

        const order = orders[0];

        if (order.status !== "pending") {
            await connection.rollback();

            return res.status(422).json({
                success: false,
                message: "Pesanan tidak dapat dibayar dengan status saat ini."
            });
        }

        const [existingPayments] = await connection.execute(
            `SELECT id, status
             FROM payments
             WHERE order_id = ?
             LIMIT 1`,
            [order_id]
        );

        if (existingPayments.length > 0) {
            await connection.rollback();

            return res.status(409).json({
                success: false,
                message: "Pembayaran untuk pesanan ini sudah dibuat.",
                data: existingPayments[0]
            });
        }

        const paymentReference =
            "PAY-" +
            crypto.randomBytes(4).toString("hex").toUpperCase();

        const [payment] = await connection.execute(
            `INSERT INTO payments
             (order_id, payment_method, amount, status,
              payment_reference, created_at, updated_at)
             VALUES (?, ?, ?, 'pending', ?, NOW(), NOW())`,
            [
                order.id,
                payment_method,
                order.total_amount,
                paymentReference
            ]
        );

        await connection.commit();

        res.status(201).json({
            success: true,
            message: "Pembayaran simulasi berhasil dibuat.",
            data: {
                id: payment.insertId,
                order_id: order.id,
                order_number: order.order_number,
                payment_method,
                amount: order.total_amount,
                status: "pending",
                payment_reference: paymentReference
            }
        });
    } catch (error) {
        await connection.rollback();
        console.error(error);

        res.status(500).json({
            success: false,
            message: "Gagal membuat pembayaran."
        });
    } finally {
        connection.release();
    }
};

// Menyelesaikan pembayaran secara simulasi
exports.confirmPayment = async (req, res) => {
    const connection = await db.getConnection();

    try {
        const { payment_id } = req.params;

        await connection.beginTransaction();

        const [payments] = await connection.execute(
            `SELECT p.id, p.order_id, p.status, o.customer_id
             FROM payments p
             INNER JOIN orders o ON o.id = p.order_id
             WHERE p.id = ?
               AND o.customer_id = ?
             LIMIT 1
             FOR UPDATE`,
            [payment_id, req.user.id]
        );

        if (payments.length === 0) {
            await connection.rollback();

            return res.status(404).json({
                success: false,
                message: "Pembayaran tidak ditemukan."
            });
        }

        const payment = payments[0];

        if (payment.status !== "pending") {
            await connection.rollback();

            return res.status(422).json({
                success: false,
                message: "Pembayaran ini sudah diproses."
            });
        }

        await connection.execute(
            `UPDATE payments
             SET status = 'paid',
                 paid_at = NOW(),
                 updated_at = NOW()
             WHERE id = ?`,
            [payment.id]
        );

        await connection.execute(
            `UPDATE orders
             SET status = 'paid',
                 updated_at = NOW()
             WHERE id = ?
               AND customer_id = ?`,
            [payment.order_id, req.user.id]
        );

        await connection.commit();

        res.json({
            success: true,
            message: "Pembayaran simulasi berhasil dikonfirmasi.",
            data: {
                payment_id: payment.id,
                order_id: payment.order_id,
                payment_status: "paid",
                order_status: "paid"
            }
        });
    } catch (error) {
        await connection.rollback();
        console.error(error);

        res.status(500).json({
            success: false,
            message: "Gagal mengonfirmasi pembayaran."
        });
    } finally {
        connection.release();
    }
};
