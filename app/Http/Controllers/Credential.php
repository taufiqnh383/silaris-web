<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Validation\Validator as ResponseValidator;
use Illuminate\Support\Str;

class Credential extends Controller
{

    use Authenticatable;
    protected string $redirectTo = '/';

    protected function guard($username = null)
    {
        return Auth::guard($username);
    }

    public function login(Request $request){
        // return $request->all();
        $credentials = [
            'username' => $request->username,
            'password' => $request->password
        ];

        // dd($credentials);
        $remember = false;
        if(isset($request->remember ))
        {$remember = true;}

        if (Auth::attempt($credentials, $remember)) {
            Auth::login(Auth::user(), $remember);
            // return redirect()->intended($this->redirectTo);
            // return 'berhasil';
            // dd(Auth::user());
            if(Auth::user()->role == 'ADMIN') {
                return redirect()->route('homeAdmin');
                // return 'berhasil login';
            }
            if(Auth::user()->role == 'SILARIS') {
                return redirect()->route('index');
            // return 'berhasil login';
            }

            return 'berhasil verifikasi';
        } else {
            return redirect(route('login'))->with('error_login', 'Tolong cek user login anda!');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect(route('home'));
    }
}
