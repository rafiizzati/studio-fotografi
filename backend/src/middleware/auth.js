const jwt = require("jsonwebtoken");
const db = require("../config/database");

async function authenticateToken(req, res, next) {
    try {
        const header = req.headers.authorization;

        if (!header || !header.startsWith("Bearer ")) {
            return res.status(401).json({
                success: false,
                message: "Token tidak ditemukan."
            });
        }

        const token = header.split(" ")[1];

        const decoded = jwt.verify(token, process.env.JWT_SECRET);

        const [users] = await db.execute(
            `SELECT id, name, email, role, status, studio_id
             FROM users
             WHERE id = ?
             LIMIT 1`,
            [decoded.sub]
        );

        if (users.length === 0) {
            return res.status(401).json({
                success: false,
                message: "Pengguna tidak ditemukan."
            });
        }

        const user = users[0];

        if (user.status !== "active") {
            return res.status(403).json({
                success: false,
                message: "Akun tidak aktif."
            });
        }

        req.user = user;
        next();
    } catch (error) {
        return res.status(401).json({
            success: false,
            message: "Token tidak valid atau sudah kedaluwarsa."
        });
    }
}

function allowRoles(...roles) {
    return (req, res, next) => {
        if (!req.user || !roles.includes(req.user.role)) {
            return res.status(403).json({
                success: false,
                message: "Kamu tidak memiliki akses."
            });
        }

        next();
    };
}

module.exports = {
    authenticateToken,
    allowRoles
};