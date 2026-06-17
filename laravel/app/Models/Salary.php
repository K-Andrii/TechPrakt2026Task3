<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    public $timestamps = false;

    protected $fillable = ['employee_name', 'amount', 'paid_at'];
}
