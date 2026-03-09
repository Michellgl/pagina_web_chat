<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str; // <-- IMPORTANTE: Para generar la contraseña
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail; // <-- NUEVO: Para enviar correos
use App\Mail\PasswordGeneratedMail; // <-- NUEVO: Nuestra plantilla de correo

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validamos solo nombre y correo (quitamos el password)
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        ]);

        // 2. Generamos una contraseña aleatoria de 10 caracteres
        $rawPassword = Str::random(10);

        // 3. Creamos el usuario en la base de datos con la contraseña encriptada
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($rawPassword),
        ]);

        event(new Registered($user));

        // 4. Enviamos el correo con la contraseña generada
        Mail::to($user->email)->send(new PasswordGeneratedMail($rawPassword));

        // 5. Redirigimos al login con un mensaje para que revise su correo
        return redirect(route('login'))->with('status', 'Registro exitoso. Te hemos enviado tu contraseña por correo.');
    }
}