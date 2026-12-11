<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** Admin studio mengubah profil studionya sendiri. */
class StudioProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.studio', ['studio' => $request->user()->studio]);
    }

    public function update(Request $request): RedirectResponse
    {
        $studio = $request->user()->studio;

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'city'        => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'whatsapp'    => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s]{8,30}$/'],
            'logo'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda + dan -.',
            'logo.image'     => 'Logo harus berupa gambar.',
            'logo.mimes'     => 'Logo harus berformat JPG, PNG, atau WebP.',
            'logo.max'       => 'Logo maksimal 2 MB.',
        ]);

        if ($request->hasFile('logo')) {
            // Ganti logo: hapus file lama supaya tidak menumpuk
            if ($studio->logo) {
                Storage::disk('public')->delete($studio->logo);
            }

            $data['logo'] = $request->file('logo')->store('studio-logos', 'public');
        } elseif ($request->boolean('remove_logo') && $studio->logo) {
            Storage::disk('public')->delete($studio->logo);
            $data['logo'] = null;
        } else {
            unset($data['logo']);
        }

        $studio->update($data);

        return back()->with('success', 'Profil studio diperbarui.');
    }
}