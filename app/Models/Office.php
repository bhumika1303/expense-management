<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'address', 'email', 'is_active'];

    public function transactions()
    {
        return $this->hasMany(OfficeTransaction::class);
    }
}
