# Dokumentasi API Katalog

Dokumentasi ini menjelaskan API katalog yang digunakan untuk menampilkan informasi studio, layanan fotografi, dan peralatan fotografi pada sistem Studio Fotografi.

**Base URL:**

```text
http://localhost:5000/api
```

## 1. Daftar Studio

**Method:** GET

**Endpoint:** `/api/studios`

**Fungsi:**

Menampilkan daftar studio yang memiliki status aktif di dalam sistem.

**Request Body:**

Tidak memerlukan Request Body karena endpoint ini menggunakan method GET.

**Contoh Respons Berhasil:**

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Arunika Studio"
        },
        {
            "id": 2,
            "name": "Kenang Studio"
        },
        {
            "id": 3,
            "name": "Lumina Studio"
        }
    ]
}
```

## 2. Daftar Layanan Fotografi

**Method:** GET

**Endpoint:** `/api/services`

**Fungsi:**

Menampilkan daftar layanan fotografi yang memiliki status aktif di dalam sistem.

**Request Body:**

Tidak memerlukan Request Body karena endpoint ini menggunakan method GET.

**Contoh Respons Berhasil:**

```json
{
    "success": true,
    "data": [
        {
            "id": 7,
            "name": "Wisuda Plus",
            "category": "Wisuda",
            "description": "Foto wisuda dengan cetak 5 lembar.",
            "image": null,
            "price": 400000,
            "duration_hours": 1,
            "status": "active",
            "studio_id": 3
        },
        {
            "id": 6,
            "name": "Prewedding Outdoor Premium",
            "category": "Prewedding",
            "description": "Prewedding outdoor dengan 2 fotografer dan tim rias.",
            "image": null,
            "price": 2500000,
            "duration_hours": 4,
            "status": "active",
            "studio_id": 3
        },
        {
            "id": 5,
            "name": "Foto Katalog Produk",
            "category": "Produk",
            "description": "Foto produk untuk katalog dan marketplace.",
            "image": null,
            "price": 400000,
            "duration_hours": 2,
            "status": "active",
            "studio_id": 2
        },
        {
            "id": 4,
            "name": "Foto Keluarga",
            "category": "Keluarga",
            "description": "Sesi foto keluarga di studio dengan properti lengkap.",
            "image": null,
            "price": 450000,
            "duration_hours": 2,
            "status": "active",
            "studio_id": 2
        },
        {
            "id": 3,
            "name": "Produk UMKM",
            "category": "Produk",
            "description": "Sesi foto produk untuk katalog online.",
            "image": "photography-services/sMj5v5gOERPmjpgsDILoOJknx4x6cIj7YvNq197x.jpg",
            "price": 500000,
            "duration_hours": 2,
            "status": "active",
            "studio_id": 1
        },
        {
            "id": 2,
            "name": "Wisuda",
            "category": "Wisuda",
            "description": "Sesi foto wisuda di studio atau outdoor.",
            "image": "photography-services/ykTrFOWIBPfFjI45jvPtPBhkT5hjn596mc99jqhF.jpg",
            "