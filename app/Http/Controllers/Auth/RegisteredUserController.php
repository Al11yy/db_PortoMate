<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): Response
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'nis' => ['required', 'string', 'unique:'.User::class], 
        'tempat_lahir' => ['nullable', 'string'],
        'tanggal_lahir' => ['nullable', 'date'],
        'agama' => ['nullable', 'in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu'],
        'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
        'alamat' => ['nullable', 'string'],
        'sosmed' => ['nullable', 'string'],
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'nis' => $request->nis,
        'tempat_lahir' => $request->tempat_lahir,
        'tanggal_lahir' => $request->tanggal_lahir,
        'agama' => $request->agama,
        'jenis_kelamin' => $request->jenis_kelamin,
        'alamat' => $request->alamat,
        'sosmed' => $request->sosmed,
    ]);

    event(new Registered($user));


    return response()->noContent();
}
}
