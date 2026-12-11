<?php

namespace App\Http\Controllers;

use App\Models\StudioApplication;
use App\Support\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Pendaftaran studio baru oleh pengunjung (belum perlu login). */
class StudioRegistrationController extends Controller
{
    public function create(): View
    {
        return view('studio-register.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:150'],
            'city'         => ['required', 'string', 'max:100'],
            'pj_name'      => ['required', 'string', 'max:100'],
            // Email ini dipakai untuk akun admin studio, jadi tidak boleh sudah terdaftar
            'email'        => [
                'required', 'email', 'max:150',
                'unique:users,email',
                Rule::unique('studio_applications', 'email')->where('status', 'pending'),
            ],
            'whatsapp'     => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s]{8,30}$/'],
            'categories'   => ['required', 'array', 'min:1'],
            'categories.*' => ['string', Rule::in(ServiceCategory::ALL)],
            'description'  => ['nullable', 'string', 'max:1000'],
            'portfolio'    => ['required', 'array', 'min:3', 'max:10'],
            'portfolio.*'  => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'email.unique'     => 'Email ini sudah terdaftar atau pengajuannya sedang ditinjau.',
            'whatsapp.regex'   => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda + dan -.',
            'categories.required' => 'Pilih minimal satu jenis layanan.',
            'portfolio.required'  => 'Unggah foto portofolio.',
            'portfolio.min'    => 'Unggah minimal 3 foto portofolio.',
            'portfolio.max'    => 'Maksimal 10 foto portofolio.',
            'portfolio.*.image' => 'Portofolio harus berupa foto.',
            'portfolio.*.mimes' => 'Foto portofolio harus berformat JPG, PNG, atau WebP.',
            'portfolio.*.max'  => 'Setiap foto portofolio maksimal 2 MB.',
        ]);

        // Satu folder per pengajuan, nama file diacak oleh Laravel
        $folder = 'studio-applications/' . Str::uuid();

        $paths = collect($request->file('portfolio'))
            ->map(fn ($file) => $file->store($folder, 'public'))
            ->values()
            ->all();

        StudioApplication::create([
            'name'        => $data['name'],
            'city'        => $data['city'],
            'pj_name'     => $data['pj_name'],
            'email'       => $data['email'],
            'whatsapp'    => $data['whatsapp'],
            'categories'  => array_values($data['categories']),
            'description' => $data['description'] ?? null,
            'portfolio'   => $paths,
            'status'      => 'pending',
        ]);

        return redirect()->route('studio.register.done');
    }

    public function done(): View
    {
        return view('studio-register.done');
    }
}