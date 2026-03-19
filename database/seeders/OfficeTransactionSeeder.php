<?php

namespace Database\Seeders;

use App\Models\Office;
use App\Models\OfficeTransaction;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OfficeTransactionSeeder extends Seeder
{
    public function run()
    {
        $office = Office::firstOrCreate([
            'code' => 'HQ',
        ], [
            'name' => 'Head Office',
            'address' => '123 Main Street, Suite 400',
            'email' => 'hq@example.com',
            'is_active' => true,
        ]);

        $sample = [
            [
                'transaction_date' => '2020-02-20',
                'description' => 'Misc Expenses',
                'credit_amount' => 3000,
                'debit_amount' => 0,
                'running_balance' => 1215,
                'transaction_type' => 'credit',
            ],
            [
                'transaction_date' => '2020-02-18',
                'description' => 'Printing sheets for office documents',
                'credit_amount' => 0,
                'debit_amount' => 285,
                'running_balance' => 4215,
                'transaction_type' => 'debit',
            ],
            [
                'transaction_date' => '2020-02-18',
                'description' => 'Snacks Party',
                'credit_amount' => 500,
                'debit_amount' => 0,
                'running_balance' => 4500,
                'transaction_type' => 'credit',
            ],
            [
                'transaction_date' => '2020-02-17',
                'description' => 'Credited to Office Account',
                'credit_amount' => 5000,
                'debit_amount' => 0,
                'running_balance' => 5000,
                'transaction_type' => 'credit',
            ],
        ];

        foreach ($sample as $data) {
            OfficeTransaction::create([
                'office_id' => $office->id,
                'transaction_date' => Carbon::parse($data['transaction_date']),
                'description' => $data['description'],
                'credit_amount' => $data['credit_amount'],
                'debit_amount' => $data['debit_amount'],
                'running_balance' => $data['running_balance'],
            ]);
        }
    }
}
