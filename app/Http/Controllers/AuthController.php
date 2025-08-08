<?php

namespace App\Http\Controllers;

use App\Http\Requests\Request;
use App\Http\Requests;
use Illuminate\Support\Facades\Hash;
use App\Models\Customer;
use Session;
use App\Models\Product;
use App\Models\Categories;
use App\Models\Price;
use App\Models\Finishing;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function register()
    {
        return view('frontend.auth.register');
    }
    
    public function actionregister(Request $request)
    {
        $user = User::create([
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'active' => 1
        ]);

        Session::flash('message', 'Register Berhasil. Akun Anda sudah Aktif silahkan Login menggunakan username dan password.');
        return redirect('register');
    }


}
