# Dokumentasi API Booking Pelanggan

## A. Membuat Booking

Endpoint ini digunakan oleh pelanggan untuk membuat pemesanan layanan fotografi.

**Endpoint:**
`POST /api/bookings`

**Base URL:**
`http://localhost:5000/api`

**Authentication:**
JWT Bearer Token (wajib).

**Request Header:**
```http
Authorization: Bearer TOKEN_JWT
Content-Type: application/json
```

**Request Body:**
```json
{
    "service_id": 7,
    "scheduled_at": "2027-01-15 10:00:00",
    "studio_id": 3
}
```

**Keterangan:**
- `service_id`: ID layanan fotografi yang dipilih pelanggan.
- `scheduled_at`: Tanggal dan waktu pelaksanaan pemotretan.
- `studio_id`: ID studio tempat layanan dipesan.

## B. Response Berhasil

Contoh response ketika booking berhasil dibuat:

```json
{
    "success": true,
    "message": "Pemesanan berhasil dibuat.",
    "data": {
        "id": 5,
        "order_number