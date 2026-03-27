<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\WelcomePasswordMail;

class AuthController extends Controller
{
    // 1. Mostrar la vista del formulario de registro
    public function showRegister()
    {
        return view('auth.register');
    }

    // 2. Procesar los datos, crear usuario y mandar correo
    public function register(Request $request)
    {
        // Validamos que llenen los campos correctamente
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
        ]);

        // Generamos una contraseña aleatoria de 8 caracteres
        $generatedPassword = Str::random(8);

        // Creamos al usuario en la base de datos
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($generatedPassword), // La guardamos encriptada por seguridad
        ]);

        // Enviamos el correo con la contraseña real (sin encriptar) al usuario
        Mail::to($user->email)->send(new WelcomePasswordMail($generatedPassword));

        // Lo mandamos al login con un mensaje de éxito
        return redirect()->route('login')->with('success', '¡Registro exitoso! Revisa tu correo electrónico para obtener tu contraseña.');
    }

    // 3. Mostrar la vista del formulario de Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // 4. Procesar el inicio de sesión
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Si el correo y contraseña coinciden...
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Cambiamos su estado a "Online" (conectado)
            $user = Auth::user();
            $user->is_online = true;
            $user->save();

            return redirect()->route('chat'); // Lo mandamos a la pantalla del chat
        }

        // Si se equivoca, lo regresamos con un error
        return back()->withErrors([
            'email' => 'El correo o la contraseña son incorrectos.',
        ]);
    }

    // 5. Cerrar sesión
    public function logout(Request $request)
    {
        // Cambiamos su estado a "Offline" (desconectado)
        $user = Auth::user();
        if($user){
            $user->is_online = false;
            $user->save();
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
    // Función para recuperar contraseña
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            // Generamos una nueva clave aleatoria
            $newPassword = Str::random(8);
            
            // Actualizamos al usuario
            $user->password = Hash::make($newPassword);
            $user->save();

            // Reutilizamos el correo que ya creamos
            Mail::to($user->email)->send(new WelcomePasswordMail($newPassword));

            return back()->with('success', 'Te hemos enviado una nueva contraseña a tu correo.');
        }

        return back()->withErrors(['email' => 'No encontramos ningún usuario con ese correo.']);
    }
}