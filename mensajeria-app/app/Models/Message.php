<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'body',
        'is_read',
        'file_path',  // <-- Nuevo
        'file_type',  // <-- Nuevo
        'file_name',  // <-- Nuevo
    ];

    // Relación: Un mensaje pertenece a un usuario que lo envía
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Relación: Un mensaje pertenece a un usuario que lo recibe
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}