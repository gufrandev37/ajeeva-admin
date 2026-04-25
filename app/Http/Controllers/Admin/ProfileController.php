<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Static Data (Current)
        |--------------------------------------------------------------------------
        | This is temporary so the UI works without database
        */
        $admin = (object) [
            'email' => 'admin@gmail.com',
            '_id'   => '68aef45b5da19456aeb8ef08',
            'date'  => '2025-08-27'
        ];


        /*
        |--------------------------------------------------------------------------
        | Dynamic Version (Future)
        |--------------------------------------------------------------------------
        | Uncomment when auth/database is ready
        */

        // $admin = auth()->user();

        return view('admin.dashboard.profiles.profile', compact('admin'));
    }
}