<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    // Los campos que permitimos guardar masivamente
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'content',
        'attachment',       // <--- NUEVO
        'attachment_type',
        'is_read'
    ];

    // Relación: Este mensaje pertenece a un "remitente" (Usuario)
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Relación: Este mensaje pertenece a un "destinatario" (Usuario)
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}