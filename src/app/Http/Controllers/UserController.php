<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $usuarios = User::whereIn('zipCode', [28080, 28081])->get();
        return view('users.index', compact('usuarios'));
    }

    public function filter()
    {
        $usuarios = DB::select(
            'SELECT * FROM users WHERE age >= ?',
            [32]
        );

        return view('users.index', compact('usuarios'));
        //return response()->json($usuarios);
    }

    public function usersWithResources()
    {
        $usuarios = User::with('recursos')
            ->has('recursos')
            ->get();

        return view('users.withResources', compact('usuarios'));
    }

    public function create()
    {
        $usuario = new User();
        $usuario->name = 'María García';
        $usuario->email = 'mgarcia@example.com';
        $usuario->password = Hash::make('123456');
        $usuario->age = 30;
        $usuario->address = 'Calle Mayor 1';
        $usuario->zipCode = 28080;
        $usuario->save();

        User::create([
            'name' => 'Juan Pérez',
            'email' => 'jperez@example.com',
            'password' => Hash::make('password'),
            'age' => 25,
            'address' => 'Calle Falsa 123',
            'zipCode' => 28080,
        ]);

        User::create([
            'name' => 'José Flores',
            'email' => 'jflores@example.com',
            'password' => Hash::make('flores'),
            'age' => 25,
            'address' => 'Calle Falsa 123',
            'zipCode' => 28080,
        ]);

        return redirect()->route('user.index');
    }
}
