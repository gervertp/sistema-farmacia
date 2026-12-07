<?php

namespace App\Http\Controllers;

use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->load('empleado.sucursal');
        $sucursales = Sucursal::select('id', 'nombre')->orderBy('nombre')->get();

        return view('profile.edit', compact('user', 'sucursales'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'nombres' => 'nullable|string|max:100',
            'apellidos' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'sucursal_id' => 'nullable|exists:sucursals,id',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($user->empleado) {
            $user->empleado->update([
                'nombres' => $validated['nombres'] ?? null,
                'apellidos' => $validated['apellidos'] ?? null,
                'telefono' => $validated['telefono'] ?? null,
                'direccion' => $validated['direccion'] ?? null,
                'sucursal_id' => $validated['sucursal_id'] ?? null,
            ]);
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Perfil actualizado correctamente.');
    }

    public function password(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user->update(['password' => $validated['password']]);

        return redirect()->route('profile.edit')
            ->with('success', 'Contraseña actualizada correctamente.');
    }
}
