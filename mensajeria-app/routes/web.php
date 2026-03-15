<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AvatarController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;
use App\Http\Controllers\GroupController;

Route::get('/groups',[GroupController::class,'index']);
Route::get('/groups/{id}',[GroupController::class,'show']);
Route::post('/groups/message',[GroupController::class,'sendMessage']);
Route::post('/group/message',[ChatController::class,'sendGroupMessage'])->middleware('auth');
Route::post('/group/send', [GroupController::class, 'sendMessage'])->name('group.send');
Route::get('/chat/{id}', [ChatController::class,'show'])->name('chat.show');
Route::get('/group/{id}', [ChatController::class, 'showGroup'])->name('group.show');
Route::get('/group/{id}', [App\Http\Controllers\GroupController::class, 'show']);
Route::post('/group/{id}/send', [App\Http\Controllers\GroupController::class, 'sendMessage']);
Route::post('/groups/store', [GroupController::class, 'store']);
Route::get('/group/{id}', [GroupController::class, 'show']);
Route::post('/group/{id}/send', [GroupController::class, 'sendMessage']);
Route::post('/groups/store', [GroupController::class, 'store']);

Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas protegidas de la aplicación (Chat y Dashboard unificados)
Route::middleware(['auth', 'verified'])->group(function () {
    // Vista principal (vacía)
    Route::get('/dashboard', [ChatController::class, 'index'])->name('dashboard');
    // Vista cuando seleccionas a un contacto (GET)
    Route::get('/chat/{id}', [ChatController::class, 'show'])->name('chat.show');
    // NUEVA RUTA: Para recibir y guardar el mensaje (POST)
    Route::post('/chat/{id}', [ChatController::class, 'store'])->name('chat.store');
});

// Rutas del perfil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Ruta para el avatar
Route::post('/actualizar-avatar', [AvatarController::class, 'update'])->name('avatar.update');


// ========================================================================
// RUTA TEMPORAL PARA DESPLIEGUE EN HOSTINGER (Puedes borrarla después)
// ========================================================================
Route::get('/instalar-ia', function () {
    try {
        // 1. Limpiamos la caché de Hostinger
        Artisan::call('optimize:clear');
        
        // 2. Creamos al usuario IA (si no existe ya)
        User::firstOrCreate(
            ['email' => 'ai@agente.com'],
            [
                'name' => 'Gemini AI', 
                'password' => bcrypt('secret123'),
                'avatar' => null
            ]
        );
        
        return "¡Éxito total! Base de datos actualizada con la IA y caché limpia en Hostinger. Ya puedes chatear (Y no olvides borrar esta ruta de tu web.php por seguridad).";
    } catch (\Exception $e) {
        return "Hubo un error al instalar: " . $e->getMessage();
    }
});

require __DIR__.'/auth.php';