<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Jika belum login, arahkan ke login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Jika sudah login, cek role
        return match (Auth::user()->role) {
            'admin'   => redirect('/admin'),
            'student' => redirect('/student'),
            'staff'   => redirect('/staff'),
            default   => abort(403)
        };
    }
}
