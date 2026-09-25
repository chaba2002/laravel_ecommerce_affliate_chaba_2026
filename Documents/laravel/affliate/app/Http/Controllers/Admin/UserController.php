<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        $user = null;

        return view('admin.users.create', compact(
            'roles',
            'user'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|unique:users',
            'password' => 'required|min:8',
            'roles' => 'array|nullable',
            'roles.*' => 'string|exists:roles,name',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'status' => 'active',
        ]);

        if ($request->has('roles') && is_array($request->roles)) {
            $user->assignRole($request->roles);
        }

        return redirect()->route('admin.users.index')
                        ->with('success', 'User ameongezwa vizuri!');
    }

        public function show(User $user)
    {
        $user->load('roles'); // Load roles zake

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|unique:users,phone,' . $user->id,
            'password' => 'nullable|min:8', // Iwe nullable badala ya required
            'roles' => 'array|nullable',
            'roles.*' => 'string|exists:roles,name',
        ]);

        // Chukua data za msingi
        $data = $request->only(['name', 'email', 'phone', 'status']);

        // Badilisha password ikiwa tu imejazwa
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        $user->syncRoles($request->roles ?? []);

        return redirect()->route('admin.users.index')
                        ->with('success', 'User amesasishwa!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')
                        ->with('success', 'User amefutwa!');
    }
}