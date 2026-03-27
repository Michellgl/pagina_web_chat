<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    // Mostrar la pantalla principal (sin chat seleccionado)
    public function index()
    {
        $users = User::where('id', '!=', Auth::id())->get();
        return view('chat', compact('users'));
    }

    // Actualizar datos y foto de perfil
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'status_message' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Máximo 2MB
        ]);

        // Actualizar textos
        $user->name = $request->name;
        $user->status_message = $request->status_message;
        $user->phone = $request->phone;

        // Manejar la imagen
        if ($request->hasFile('avatar')) {
            // Borrar foto anterior si existe
            if ($user->avatar) {
                $oldPath = str_replace('/storage/', 'public/', $user->avatar);
                Storage::delete($oldPath);
            }

            // Guardar nueva foto
            $path = $request->file('avatar')->store('public/avatars');
            
            // EL AJUSTE PARA WINDOWS
            $url = Storage::url($path);
            $user->avatar = str_replace('\\', '/', $url);
        }

        $user->save();

        return back()->with('success', 'Perfil actualizado correctamente.');
    }

    // Mostrar la conversación con un usuario específico
    public function showChat($id)
    {
        $users = User::where('id', '!=', Auth::id())->get();
        $activeUser = User::findOrFail($id);

        // Novedad: Marcar los mensajes que ME ENVIÓ este usuario como LEÍDOS
        Message::where('sender_id', $id)
               ->where('receiver_id', Auth::id())
               ->where('is_read', false)
               ->update(['is_read' => true]);

        $messages = Message::where(function($query) use ($id) {
            $query->where('sender_id', Auth::id())->where('receiver_id', $id);
        })->orWhere(function($query) use ($id) {
            $query->where('sender_id', $id)->where('receiver_id', Auth::id());
        })->orderBy('created_at', 'asc')->get();

        return view('chat', compact('users', 'activeUser', 'messages'));
    }

    // Guardar el mensaje en la base de datos
    // Guardar el mensaje y/o archivo en la base de datos
    public function sendMessage(Request $request, $id)
    {
        $request->validate([
            'content' => 'nullable|string', // Ahora es opcional
            'file' => 'nullable|file|max:10240', // Archivos de hasta 10MB
        ]);

        // Evitar que envíen un mensaje totalmente vacío (sin texto y sin archivo)
        if (!$request->filled('content') && !$request->hasFile('file')) {
            return back();
        }

        $attachmentPath = null;
        $attachmentType = null;

        // Si el usuario adjuntó un archivo
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $mimeType = $file->getMimeType();

            // Detectar si es Imagen, Video o un Documento normal
            if (str_starts_with($mimeType, 'image/')) {
                $attachmentType = 'image';
            } elseif (str_starts_with($mimeType, 'video/')) {
                $attachmentType = 'video';
            } else {
                $attachmentType = 'file';
            }

            // Crear un nombre único para el archivo
            $fileName = time() . '_' . $file->getClientOriginalName();
            
            // Mover físicamente el archivo a la carpeta public/storage/attachments
            $file->move(public_path('storage/attachments'), $fileName);
            
            // Guardar la ruta limpia en la base de datos
            $attachmentPath = '/storage/attachments/' . $fileName;
        }

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $id,
            'content' => $request->input('content'),
            'attachment' => $attachmentPath,
            'attachment_type' => $attachmentType,
            'is_read' => false,
        ]);

        return back(); 
    }

    // Función silenciosa para obtener los mensajes actualizados (AJAX)
    public function getMessages($id)
    {
        // Novedad: También los marcamos como leídos si tenemos el chat abierto
        Message::where('sender_id', $id)
               ->where('receiver_id', Auth::id())
               ->where('is_read', false)
               ->update(['is_read' => true]);

        $messages = Message::where(function($query) use ($id) {
            $query->where('sender_id', Auth::id())->where('receiver_id', $id);
        })->orWhere(function($query) use ($id) {
            $query->where('sender_id', $id)->where('receiver_id', Auth::id());
        })->orderBy('created_at', 'asc')->get();

        return view('messages', compact('messages'));
    }
}