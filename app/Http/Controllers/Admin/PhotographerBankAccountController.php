<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhotographerBankAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PhotographerBankAccountController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', PhotographerBankAccount::class);

        $bankAccounts = PhotographerBankAccount::with([
            'photographer',
            'verifier',
        ])
            ->latest()
            ->paginate(10);

        return view('admin::admin.bank-accounts', compact('bankAccounts'));
    }

    public function verify(
        Request $request,
        PhotographerBankAccount $bankAccount
    ): RedirectResponse {
        Gate::authorize('verify', $bankAccount);

        $data = $request->validate([
            'verification_status' => [
                'required',
                'in:verified,rejected',
            ],
            'rejection_reason' => [
                'nullable',
                'required_if:verification_status,rejected',
                'string',
                'max:1000',
            ],
        ]);

        $bankAccount->update([
            'verification_status' => $data['verification_status'],
            'verified_at' => $data['verification_status'] === 'verified'
                ? now()
                : null,
            'verified_by' => $request->user()->getAuthIdentifier(),
            'rejection_reason' => $data['verification_status'] === 'rejected'
                ? $data['rejection_reason']
                : null,
        ]);

        return redirect()
            ->route('admin.bank-accounts.index')
            ->with('success', 'Status rekening bank berhasil diperbarui.');
    }
}
