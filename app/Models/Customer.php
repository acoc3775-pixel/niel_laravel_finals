<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'user_id', 'name', 'email', 'phone',
        'address', 'company', 'notes', 'status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}