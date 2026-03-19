<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficeTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'office_id',
        'transaction_date',
        'description',
        'transaction_type',
        'credit_amount',
        'debit_amount',
        'running_balance',
    ];

    protected $dates = ['transaction_date'];

    public function office()
    {
        return $this->belongsTo(Office::class);
    }
}
