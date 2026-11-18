<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PhotographerBankAccountController extends Controller
{
    public function index(): View
    {
        $bankAccounts = $this->user()->bankAccounts()
            ->latest()
            ->get();

        return view('photographer.bank-accounts', compact('bankAccounts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_holder' => ['required', 'string', 'max:150'],
            'account_number' => ['required', 'string', 'max:100'],
        ]);

        $user = $request->user();

        $existingAccount = $user->bankAccounts()
            ->where('verification_status', 'pending')
            ->exists();

        if ($existingAccount) {
            return back()->withErrors([
                'account_number' => 'Masih ada rekening yang menunggu verifikasi.',
            ])->withInput();
        }

        $user->bankAccounts()->create([
            'bank_name' => $data['bank_name'],
            'account_holder' => $data['account_holder'],
            'account_number' => $data['account_number'],
            'verification_status' => 'pending',
        ]);

        return redirect()
            ->route('photographer.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil diajukan dan menunggu verifikasi admin.');
    }

    private function user()
    {
        return request()->user();
    }
}
