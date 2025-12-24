<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserController extends Controller
{
    public function create()
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'expired_at' => $data['expired_at'],
            'membership_number' => $this->generateMembershipNumber(),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully. Membership Number: ' . $user->membership_number);
    }

    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();
        
        $user->update($data);

        return redirect()->route('users.show', $user)
            ->with('success', 'User updated successfully');
    }

    protected function generateMembershipNumber()
    {
        do {
            $number = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (User::where('membership_number', $number)->exists());

        return $number;
    }

    public function destroy(User $user)
    {
        $user->delete();
        
        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully');
    }
}
