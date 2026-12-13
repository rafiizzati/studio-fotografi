# Dokumentasi API Autentikasi

## 1. Dokumentasi API Autentikasi

### A. Registrasi Pelanggan

**Method:** POST

**Endpoint:** `/api/auth/register`

**Request Body:**

```json
{
    "name": "Pelanggan Dokumentasi",
    "email": "pelanggan.dokumentasi@foto.test",
    "password": "Password123"
}
```

**Ketentuan:**
- Nama, email, dan password wajib diisi.
- Password minimal 8 karakter.
- Email tidak boleh sudah digunakan.
- Role otomatis `customer`.
- Status otomatis `active`.
- Password disimpan dalam bentuk hash.

**Contoh Respons Berhasil:**

```json
{
    "success": true,
    "message": "Registrasi berhasil.",
    "data": {
        "id": 18,
        "name": "Pelanggan Dokumentasi",
        "email": "pelanggan.dokumentasi@foto.test",
        "role": "customer"
    }
}
```

### B. Login Pelanggan

**Method:** POST

**Endpoint:** `/api/auth/login`

**Request Body:**

```json
{
    "email": "pelanggan.dokumentasi@foto.test",
    "password": "Password123"
}
```

**Contoh Respons Berhasil:**

```json
{
    "success": true,
    "message": "Login berhasil.",
    "data": {
        "token": "TOKEN_JWT",
        "user": {
            "id": 18,
            "name": "Pelanggan Dokumentasi",
            "email": "pelanggan.dokumentasi@foto.test",
            "role": "customer",
            "studio_id": null
        }
    }
}
```

Token JWT digunakan untuk mengakses endpoint yang membutuhkan autentikasi. `TOKEN_JWT` merupakan contoh pengganti token asli.

### C. Melihat Profil Pengguna

**Method:** GET

**Endpoint:** `/api/auth/profile`

**Header:**

```http
Authorization: Bearer TOKEN_JWT
```

**Contoh Respons Berhasil:**

```json
{
    "success": true,
    "data": {
        "id": 18,
        "name": "Pelanggan Dokumentasi",
        "email": "pelanggan.dokumentasi@foto.test",
        "role": "customer",
        "status": "active",
        "studio_id": null
    }
}
```

### D. Penggunaan Token JWT

Token JWT digunakan untuk memastikan bahwa pelanggan sudah login ketika mengakses endpoint yang membutuhkan autentikasi.

**Cara penggunaan:**
1. Pelanggan melakukan login melalui `POST /api/auth/login`.
2. Jika login berhasil, backend memberikan token JWT.
3. Token digunakan saat mengakses endpoint yang membutuhkan autentikasi.
4. Token dikirim melalui Header dengan format:

```http
Authorization: Bearer TOKEN_JWT
```

5. Backend memeriksa token melalui middleware