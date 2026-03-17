<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        if (session()->has('user_id') && session()->has('user_role')) {
            return $this->redirectByRole(session('user_role'));
        }

        return view('login');
    }

    public function registerForm()
    {
        if (session()->has('user_id') && session()->has('user_role')) {
            return $this->redirectByRole(session('user_role'));
        }

        return view('register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Ingresa un correo válido.',
            'password.required' => 'La contraseña es obligatoria.'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            session()->put('user_id', $user->id);
            session()->put('user_name', $user->name);
            session()->put('user_role', $user->role);

            session()->save();

            return $this->redirectByRole($user->role);
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Credenciales incorrectas.');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'confirmed',
                'regex:/^[A-Z](?=.*[a-z])(?=.*\d)(?=.*[\W_]).{7,}$/'
            ]
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Ingresa un correo válido.',
            'email.unique' => 'Ese correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.regex' => 'La contraseña no es válida'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'comprador'
        ]);

        session()->put('user_id', $user->id);
        session()->put('user_name', $user->name);
        session()->put('user_role', $user->role);

        session()->save();

        return redirect('/comprador')->with('success', 'Registro exitoso. Bienvenido.');
    }

    public function logout()
    {
        session()->flush();
        session()->invalidate();
        session()->regenerateToken();

        return redirect('/');
    }

    private function redirectByRole($role)
    {
        if ($role === 'admin') {
            return redirect('/admin');
        }

        if ($role === 'vendedor') {
            return redirect('/vendedor');
        }

        if ($role === 'comprador') {
            return redirect('/comprador');
        }

        session()->flush();
        return redirect('/');
    }
}
