<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultingRequest extends Model
{
    protected $fillable = ['hours', 'price', 'name', 'email', 'website', 'topic', 'ip'];
}
