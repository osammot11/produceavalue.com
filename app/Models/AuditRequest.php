<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditRequest extends Model
{
    protected $fillable = [
        'business_type',
        'monthly_spend',
        'name',
        'email',
        'website',
        'problem',
        'ip',
    ];
}
