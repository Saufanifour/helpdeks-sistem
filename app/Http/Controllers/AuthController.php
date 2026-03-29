<?php

namespace App\Http\Controllers;


use App\Models\Department;
use App\Models\Division;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request){
        $request->validate([
            'email' => 'required|email|max:50',
            'password' => 'required|max:50',
        ]);
       if(Auth::attempt($request->only('email', 'password'), $request->remember)){
    $request->session()->regenerate();

    if(Auth::user()->role == 'customer') {
        return redirect('/user');
    }

    return redirect('/dashboard');  
}

  return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->withInput();
    }


   public function register(Request $request)
{


    $request->validate([
        'name' => 'required|max:50',
        'email' => 'required|email|max:50|unique:users,email',
        'password' => 'required|min:8|max:50',
        'department_id' => 'required|exists:departments,id',
        'division_id' => 'required|exists:divisions,id',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => $request->password, 
        'department_id' => $request->department_id,
        'division_id' => $request->division_id,
        'status' => 'active',
        'role' => 'customer',
    ]);

    return redirect('/login')->with('success', 'Register berhasil, silakan login.');
}



   public function logout()
{
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
}

public function showRegisterForm()
{
    $departments = Department::all();
    $divisions = Division::all();

    return view('auth.register', compact('departments', 'divisions'));
}

}


