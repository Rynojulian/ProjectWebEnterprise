<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $r, User $user)
    {
        $r->validate([
            'name' => 'required|string|max:255',
            'is_admin' => 'nullable|boolean',
            'password' => 'nullable|min:6|confirmed'
        ]);

        $user->name = $r->name;
        $user->is_admin = $r->filled('is_admin');
        if ($r->filled('password')) {
            $user->password = Hash::make($r->password);
        }
        $user->save();
        return redirect()->route('admin.users.index')->with('status','User updated.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('status','User deleted.');
    }
}
