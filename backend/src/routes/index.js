
const express = require("express");
const router = express.Router();

const auth = require("../controllers/authController");
const catalog = require("../controllers/catalogController");
const booking = require("../controllers/bookingController");
const payment = require("../controllers/paymentController");

const {
    authenticateToken,
    allowRoles
} = require("../middleware/auth");

// ========================================
// AUTENTIKASI
// ========================================

router.post("/auth/register", auth.register);
router.post("/auth/login", auth.login);
router.get("/auth/profile", authenticateToken, auth.profile);


// ========================================
// KATALOG PUBLIK
// ========================================

router.get("/studios", catalog.getStudios);
router.get("/services", catalog.getServices);
router.get("/equipment", catalog.getEquipment);


// ========================================
// PEMESANAN KHUSUS CUSTOMER
// ========================================

router.get(
    "/bookings",
    authenticateToken,
    allowRoles("customer"),
    booking.getBookings
);

router.post(
    "/bookings",
    authenticateToken,
    allowRoles("customer"),
    booking.createBooking
);


// ========================================
// PEMBAYARAN KHUSUS CUSTOMER
// ========================================

router.get(
    "/payments",
    authenticateToken,
    allowRoles("customer"),
    payment.getPayments
);

router.post(
    "/payments",
    authenticateToken,
    allowRoles("customer"),
    payment.createPayment
);

router.post(
    "/payments/:payment_id/confirm",
    authenticateToken,
    allowRoles("customer"),
    payment.confirmPayment
);


module.exports = router;
