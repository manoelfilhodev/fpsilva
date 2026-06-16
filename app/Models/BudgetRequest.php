<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetRequest extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'city',
        'service_type',
        'message',
        'status',
    ];
}
