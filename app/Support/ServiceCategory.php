<?php

namespace App\Support;

/**
 * Kategori layanan yang seragam di semua studio.
 * Dipakai untuk filter di beranda (mis. "Prewedding" menampilkan
 * semua studio yang menyediakan prewedding).
 */
final class ServiceCategory
{
    public const ALL = ['Prewedding', 'Wisuda', 'Produk', 'Keluarga'];
}