<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\OfficeTransaction;
use Illuminate\Http\Request;

class OfficeTransactionController extends Controller
{
    public function index()
    {
        $transactions = OfficeTransaction::with('office')
            ->orderByDesc('transaction_date')
            ->get();

        return view('office_transactions.index', compact('transactions'));
    }

    public function create()
    {
        return view('office_transactions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaction_type' => ['required', 'in:credit,debit'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        $office = Office::firstOrCreate(
            ['code' => 'HQ'],
            [
                'name' => 'Head Office',
                'address' => '123 Main Street, Suite 400',
                'email' => 'hq@example.com',
                'is_active' => true,
            ]
        );

        $last = OfficeTransaction::where('office_id', $office->id)
            ->orderByDesc('transaction_date')
            ->first();

        $previousBalance = $last?->running_balance ?? 0;
        $amount = (float) $data['amount'];
        $credit = $data['transaction_type'] === 'credit' ? $amount : 0;
        $debit = $data['transaction_type'] === 'debit' ? $amount : 0;
        $runningBalance = $previousBalance + $credit - $debit;

        OfficeTransaction::create([
            'office_id' => $office->id,
            'transaction_date' => now(),
            'description' => $data['description'],
            'transaction_type' => $data['transaction_type'],
            'credit_amount' => $credit,
            'debit_amount' => $debit,
            'running_balance' => $runningBalance,
        ]);

        return redirect()->route('office-transactions.index');
    }
}
