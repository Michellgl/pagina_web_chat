<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AvatarController extends Controller
{
    public function update(Request $request)
    {
        // 1. Validamos que sea una imagen de máximo 2MB
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $user = auth()->user();

        // 2. Si ya tenía una foto antes, la borramos para ahorrar espacio
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // 3. Guardamos la nueva foto en la carpeta "avatars"
        $ruta = $request->file('avatar')->store('avatars', 'public');

        // 4. Actualizamos el usuario en la base de datos
        $user->avatar = $ruta;
        $user->save();

        // 5. Devolvemos la URL nueva a JavaScript para actualizar la pantalla
        return response()->json([
            'url' => Storage::url($ruta)
        ]);
    }
}