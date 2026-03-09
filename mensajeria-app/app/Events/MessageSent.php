<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// Usamos ShouldBroadcastNow para que Pusher no espere a las "colas" y lo envíe al milisegundo
class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * El mensaje que se va a transmitir.
     * Al ser público, Laravel lo convierte automáticamente a JSON para Pusher.
     */
    public $message;

    public function __construct(Message $message)
    {
        // Pasamos el mensaje completo con sus nuevos campos: file_path, file_type, etc.
        $this->message = $message;
    }

    /**
     * Definimos el canal privado del receptor.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->message->receiver_id),
        ];
    }

    /**
     * Opcional: Esto asegura que Pusher reciba exactamente los nombres de las columnas.
     */
    public function broadcastWith(): array
    {
        return [
            'message' => $this->message
        ];
    }
}