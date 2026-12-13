const db = require("../config/database");
const bcrypt = require("bcryptjs");
const jwt = require("jsonwebtoken");

exports.register = async (req, res) => {
    try {
        const { name, email, password } = req.body;

        if (!name || !email || !password) {
            return res.status(422).json({
                success: false,
                message: "Nama, email, dan password wajib diisi."
            });
        }

        if (password.length < 8) {
            return res.status(422).json({
                success: false,
                message: "Password minimal 8 karakter."
            });
        }

        const [existing] = await db.execute(
            "SELECT id FROM users WHERE email = ? LIMIT 1",
            [email]
        );

        if (existing.length > 0) {
            return res.status(409).json({
                success: false,
                message: "Email sudah digunakan."
            });
        }

        const hashedPassword = await bcrypt.hash(password, 12);

        const [result] = await db.execute(
            `INSERT INTO users
             (name, email, role, status, password, created_at, updated_at)
             VALUES (?, ?, 'customer', 'active', ?, NOW(), NOW())`,
            [name, email, hashedPassword]
        );

        return res.status(201).json({
            success: true,
            message: "Registrasi berhasil.",
            data: {
                id: result.insertId,
                name,
                email,
                role: "customer"
            }
        });
    } catch (error) {
        console.error(error);

        return res.status(500).json({
            success: false,
            message: "Terjadi kesalahan saat registrasi."
        });
    }
};

exports.login = async (req, res) => {
    try {
        const { email, password } = req.body;

        if (!email || !password) {
            return res.status(422).json({
                success: false,
                message: "Email dan password wajib diisi."
            });
        }

        const [users] = await db.execute(
            `SELECT id, name, email, password, role, status, studio_id
             FROM users
             WHERE email = ?
             LIMIT 1`,
            [email]
        );

        if (users.length === 0) {
            return res.status(401).json({
                success: false,
                message: "Email atau password salah."
            });
        }

        const user = users[0];

        const validPassword = await bcrypt.compare(
            password,
            user.password
        );

        if (!validPassword) {
            return res.status(401).json({
                success: false,
                message: "Email atau password salah."
            });
        }

        if (user.status !== "active") {
            return res.status(403).json({
                success: false,
                message: "Akun tidak aktif."
            });
        }

        const token = jwt.sign(
            { sub: user.id },
            process.env.JWT_SECRET,
            { expiresIn: process.env.JWT_EXPIRES_IN || "1d" }
        );

        return res.json({
            success: true,
            message: "Login berhasil.",
            data: {
                token,
                user: {
                    id: user.id,
                    name: user.name,
                    email: user.email,
                    role: user.role,
                    studio_id: user.studio_id
                }
            }
        });
    } catch (error) {
        console.error(error);

        return res.status(500).json({
            success: false,
            message: "Terjadi kesalahan saat login."
        });
    }
};

exports.profile = async (req, res) => {
    return res.json({
        success: true,
        data: req.user
    });
};