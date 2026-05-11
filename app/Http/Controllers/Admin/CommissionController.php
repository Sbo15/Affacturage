<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommissionRate;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    public function index()
    {
        $rates = CommissionRate::orderBy('days_from')->paginate(50);
        return view('admin.commissions.index', compact('rates'));
    }

    public function update(Request $request, CommissionRate $commission)
    {
        $data = $request->validate([
            'rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'bank_share' => ['required', 'numeric', 'min:0', 'max:100'],
            'insurance_share' => ['required', 'numeric', 'min:0', 'max:100'],
            'admin_share' => ['required', 'numeric', 'min:0', 'max:100'],
            'tax_share' => ['required', 'numeric', 'min:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $commission->update($data);
        return back()->with('success', 'Le taux a été mis à jour.');
    }
}
