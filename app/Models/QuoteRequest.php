<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    protected $fillable = ['project_type', 'name', 'email', 'website', 'description', 'ip'];
}
