<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $roles = Role::all();
        $dstmst = District::select('DSM_DSCD', 'DSM_DSNM')->orderBy('DSM_DSNM', 'ASC')->get();
        return view('auth.register', compact('roles', 'dstmst'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'role_id' => ['required','exists:roles,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'district_id'=>'nullable',
        ]);

        $role = Role::find($request->role_id);

        $user = User::create([

            'role_id' =>$request->role_id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'district_id' =>$request->district_id
        ]);

        event(new Registered($user));

        // Auth::login($user);

        return redirect()->back()->with('success',"New user {$role->name} created successfully!");
    }
}
