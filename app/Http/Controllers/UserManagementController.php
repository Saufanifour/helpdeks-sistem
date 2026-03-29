<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use App\Models\Division;
use Illuminate\Http\Request;
use illuminate\Support\str;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['department','division']);

        if ($request->role) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10);
        $departments = Department::all();
        $divisions = Division::all();

        return view('admin.usermanagement', compact('users','departments','divisions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'email' => 'required|email|max:50|unique:users,email',
            'password' => 'required|min:8|max:50',
            'role' => 'required|in:admin,staff',
            'department_id' => 'required|exists:departments,id',
            'division_id' => 'required|exists:divisions,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // auto hash dari model
            'role' => $request->role,
            'department_id' => $request->department_id,
            'division_id' => $request->division_id,
            'status' => 'active'
        ]);

        return back()->with('success','User berhasil dibuat');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->role == 'admin') {
            return back()->with('error','Admin tidak bisa dihapus');
        }

        $user->delete();

        return back()->with('success','User berhasil dihapus');
    }

public function resetPassword(Request $request, $id)
{
    $request->validate([
        'new_password' => 'required|min:6'
    ]);

    $user = User::findOrFail($id);

    if($user->role == 'admin'){
        return back()->with('error','Password admin tidak bisa direset');
    }

    $user->password = $request->new_password;
    $user->save();

    return back()->with('success','Password berhasil diubah');
}


}