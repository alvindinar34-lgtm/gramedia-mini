<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
// hashing / enkripsi : mengubah plan text menjadi karakter acak
// pw fema123 : bcweufqojsf
use  Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi data
        $validateData = $request->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'max:10'],
        ]);

       
        User::create([
            
            'name' => $validateData['name'],
            'email' => $validateData['email'],
            'password' => Hash::make($validateData['password']),
            'role' => 'user'
        ]);

       
        return redirect()->route('login')->with('success', 'akun berhasil dibuat. Silahkan login!');
    }

    public function login(Request $request)
    {
        $validateData = $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ]);

        // Auth::atempt() : memerlukan data username/email dan pw yg uda di hashing.
        // yang di lakukannya :
        // 1. cek pw yg di hashing apakah sama kaya pw text yg di input
        // 2. mencocokan username/email dan pw tsb
        // 3. kalau cocok data penggunanya disimpan di session/cookies web
        $data = [
            "email" => $validateData["email"],
            "password" => $validateData["password"],
        ];

        if (Auth::attempt($data)) {
            // regenerate idsession after login berhasil
            $request->session()->regenerate();

            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success','Login Berhasil');
            } else {
                // jika berhasil login, maka akan di arahkan ke mana
                return redirect()->route('home')->with('success', 'Login Berhasil');
            }
        } else {
            // jika gagal login, diarahkan kemana
            return redirect()->route('login')->with('error', 'Email dan Password tidak sesuai. Silahkan coba lagi!');
        }
    }

    

    public function logout() {
        // hapus sesi login
        Auth::logout();
        // setelah do logoutin, arahkan ke halamab mana
        return redirect()->route('home')->with('success','Anda telah logout!');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
