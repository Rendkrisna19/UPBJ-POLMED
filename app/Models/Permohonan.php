<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permohonan extends Model
{
    protected $table = 'tb_permohonans';
    protected $guarded = ['id'];

    // Relasi ke Item (One to Many)
    public function items()
    {
        return $this->hasMany(ItemPermohonan::class, 'permohonan_id');
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}