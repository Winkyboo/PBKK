<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VoucherController extends Controller
{
    public function index(): View
    {
        $vouchers = Voucher::latest()->paginate(12);
        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function create(): View
    {
        return view('admin.vouchers.form', ['voucher' => new Voucher(), 'isEdit' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'min:3', 'max:40', 'unique:vouchers,code'],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'type' => ['required', 'in:percentage,fixed'],
            'value' => ['required', 'numeric', 'min:1'],
            'min_purchase' => ['required', 'numeric', 'min:0'],
            'max_discount' => ['nullable', 'numeric', 'min:0'],
            'quota' => ['required', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Voucher::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'type' => $validated['type'],
            'value' => $validated['value'],
            'min_purchase' => $validated['min_purchase'],
            'max_discount' => ! empty($validated['max_discount']) ? $validated['max_discount'] : null,
            'quota' => $validated['quota'],
            'starts_at' => ! empty($validated['starts_at']) ? $validated['starts_at'] : null,
            'expires_at' => ! empty($validated['expires_at']) ? $validated['expires_at'] : null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher promo berhasil ditambahkan.');
    }

    public function edit(Voucher $voucher): View
    {
        return view('admin.vouchers.form', ['voucher' => $voucher, 'isEdit' => true]);
    }

    public function update(Request $request, Voucher $voucher): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'min:3', 'max:40', 'unique:vouchers,code,' . $voucher->id],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'type' => ['required', 'in:percentage,fixed'],
            'value' => ['required', 'numeric', 'min:1'],
            'min_purchase' => ['required', 'numeric', 'min:0'],
            'max_discount' => ['nullable', 'numeric', 'min:0'],
            'quota' => ['required', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $voucher->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'type' => $validated['type'],
            'value' => $validated['value'],
            'min_purchase' => $validated['min_purchase'],
            'max_discount' => ! empty($validated['max_discount']) ? $validated['max_discount'] : null,
            'quota' => $validated['quota'],
            'starts_at' => ! empty($validated['starts_at']) ? $validated['starts_at'] : null,
            'expires_at' => ! empty($validated['expires_at']) ? $validated['expires_at'] : null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.vouchers.index')
            ->with('success', "Voucher {$voucher->code} berhasil diperbarui.");
    }

    public function destroy(Voucher $voucher): RedirectResponse
    {
        $code = $voucher->code;
        $voucher->delete();

        return redirect()->route('admin.vouchers.index')
            ->with('success', "Voucher {$code} berhasil dihapus.");
    }
}
