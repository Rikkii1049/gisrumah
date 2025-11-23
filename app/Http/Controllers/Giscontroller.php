<?php

namespace App\Http\Controllers;

use App\Models\Resto;
use Illuminate\Http\Request;


class Giscontroller extends Controller{

    public function homepage(){
        return view('home');
    }

    public function login(){
        return view('login');
    }

    public function loginPost(Request $request){
        if ($request->username === env('MASTER_USERNAME') && 
            $request->password === env('MASTER_PASSWORD')) {
            session(['logged_in' => true]);
            return redirect('/admin');
        }

        return back()->with('error', 'Invalid credentials');
    }

    public function adminpage(Request $request)
    {
        if (!$request->session()->get('logged_in')) {
            return redirect('/login');
        }
        $restos = Resto::all();
        return view('admin', compact('restos'));
    }

    public function logout(Request $request){
        // Clear all session data
        $request->session()->flush();

        // Redirect to login page
        return redirect('/login')->with('success', 'You have been logged out!');
    }

}

?>