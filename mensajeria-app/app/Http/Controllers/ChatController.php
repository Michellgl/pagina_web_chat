<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use App\Events\MessageSent;
use App\Services\GeminiService; // Importamos el servicio de IA
use Illuminate\Http\Request;

class ChatController extends Controller
{
    // Carga la pantalla inicial (sin chat seleccionado)
    public function index()
    {
        $contactos = User::where('id', '!=', auth()->id())->get();
        
        return view('dashboard', compact('contactos'));
    }

    // Carga la pantalla cuando le das clic a un contacto
    public function show($id)
    {
        $contactos = User::where('id', '!=', auth()->id())->get();
        $contactoSeleccionado = User::findOrFail($id);

        // Buscar el historial de mensajes entre tú y ese contacto
        $mensajes = Message::where(function ($query) use ($id) {
            $query->where('sender_id', auth()->id())
                  ->where('receiver_id', $id);
        })->orWhere(function ($query) use ($id) {
            $query->where('sender_id', $id)
                  ->where('receiver_id', auth()->id());
        })->orderBy('created_at', 'asc')->get();

        return view('dashboard', compact('contactos', 'contactoSeleccionado', 'mensajes'));
    }

    // Guarda el mensaje y gestiona la respuesta de la IA
    public function store(Request $request, $id, GeminiService $gemini)
    {
        // 1. Validamos que haya un texto O un archivo (máximo 10MB)
        $request->validate([
            'body' => 'nullable|string|max:1000',
            'file' => 'nullable|file|max:10240',
        ]);

        if (!$request->body && !$request->hasFile('file')) {
            return back();
        }

        $filePath = null;
        $fileType = null;
        $fileName = null;

        // 2. Procesamiento de archivos (Imagen, Video o Documento)
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $mime = $file->getMimeType();

            if (str_starts_with($mime, 'image/')) {
                $fileType = 'image';
            } elseif (str_starts_with($mime, 'video/')) {
                $fileType = 'video';
            } else {
                $fileType = 'document';
            }

            $filePath = $file->store('chat_files', 'public');
        }

        // 3. Guardamos tu mensaje en la base de datos
        $mensajeNuevo = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $id,
            'body' => $request->body,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'file_name' => $fileName,
            'is_read' => false,
        ]);

        // Notificamos por Pusher a los demás (en caso de chats entre humanos)
        broadcast(new MessageSent($mensajeNuevo))->toOthers();

        // 4. LÓGICA DE IA: Si el receptor es el Agente Gemini
        $receptor = User::find($id);
        if ($receptor && $receptor->email === 'ai@agente.com') {
            
            // Obtenemos los últimos 10 mensajes para dar contexto a la IA (Memoria)
            $historial = Message::where(function($q) use ($id) {
                $q->where('sender_id', auth()->id())->where('receiver_id', $id);
            })->orWhere(function($q) use ($id) {
                $q->where('sender_id', $id)->where('receiver_id', auth()->id());
            })->latest()->take(10)->get()->reverse();

            // Llamamos al servicio de Gemini
            // Si el mensaje solo fue un archivo sin texto, le avisamos a la IA
            $prompt = $request->body ?: "[El usuario ha enviado un archivo: $fileName]";
           // Cámbiala a esto:
            $respuestaIA = $gemini->obtenerRespuesta($prompt);

            // Guardamos la respuesta de la IA como un nuevo mensaje
            $msgIA = Message::create([
                'sender_id' => $id, // El ID de la IA es el remitente
                'receiver_id' => auth()->id(),
                'body' => $respuestaIA,
            ]);

            // IMPORTANTE: Avisamos a nuestra propia pantalla por Pusher para que el mensaje aparezca sin refrescar
            broadcast(new MessageSent($msgIA));
        }

        return back();
    }
}