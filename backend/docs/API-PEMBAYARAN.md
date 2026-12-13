# Dokumentasi API Pembayaran

API Pembayaran digunakan untuk membuat pembayaran simulasi, melihat riwayat pembayaran, dan mengonfirmasi pembayaran pelanggan.

**Base URL:**
`http://localhost:5000/api`

**Authentication:**
Semua endpoint pembayaran membutuhkan JWT Bearer Token pelanggan.

## A. Membuat Pembayaran

Endpoint ini digunakan pelanggan untuk membuat pembayaran atas pesanan yang berstatus `pending`.

**Method:** `POST`

**Endpoint:** `/payments`

**Request Header:**
```http
Authorization: Bearer TOKEN_JWT
Content-Type: application/json
```

**Request Body:**
```json
{
    "order_id": 4,
    "payment_method": "transfer_bank"
}
```

Metode pembayaran yang tersedia:
- `transfer_bank`
- `e_wallet`
- `qris`

**Contoh Response Berhasil:**
```json
{
    "success": true,
    "message": "Pembayaran simulasi berhasil dibuat.",
    "data": {
        "id": 1,
        "order_id": 4,
        "order_number": "ORD-20261213-04B1",
        "payment_method": "transfer_bank",
        "amount": 400000,
        "status": "pending",
        "payment_reference": "PAY-087661C4"
    }
}
```

## B. Mengonfirmasi Pembayaran

Endpoint ini digunakan untuk mengonfirmasi pembayaran simulasi milik pelanggan.

**Method:** `POST`

**Endpoint:** `/payments/{payment_id}/confirm`

**Contoh Endpoint:**
`POST /payments/1/confirm`

**Request Header:**
```http
Authorization: Bearer TOKEN_JWT
```

**Request Body:** Tidak membutuhkan body.

**Contoh Response Berhasil:**
```json
{
    "success": true,
    "message": "Pembayaran simulasi berhasil dikonfirmasi.",
    "data": {
        "payment_id": 1,
        "order_id": 4,
        "payment_status": "paid",
        "order_status": "paid"
    }
}
```

Setelah pembayaran dikonfirmasi, status pembayaran dan pesanan berubah menjadi `paid`.

## C. Melihat Riwayat Pembayaran

Endpoint ini digunakan pelanggan untuk melihat riwayat pembayaran miliknya.

**Method:** `GET`

**Endpoint:** `/payments`

**Request Header:**
```http
Authorization: Bearer TOKEN_JWT
```

Response berisi daftar pembayaran milik pelanggan yang sedang login.

## D. Ringkasan Endpoint Pembayaran

| Method | Endpoint | Keterangan | Authentication |
|---|---|---|---|
| GET | `/payments` | Melihat riwayat pembayaran pelanggan | Wajib |
| POST | `/payments` | Membuat pembayaran simulasi | Wajib |
| POST | `/payments/{payment_id}/confirm` | Mengonfirmasi pembayaran simulasi | Wajib |

**