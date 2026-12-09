<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function index() { return view('settings'); }

    /** Ubah username dan email pengguna yang sedang login */
    public function updateProfile(Request $r)
    {
        $user = $r->user();
        $d = $r->validateWithBag('profile', [
            'username' => ['required', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], ['required' => 'This field is required.', 'unique' => 'This :attribute is already used.']);
        $user->update($d + ['name' => $d['username']]);
        return redirect()->route('settings')->with('ok', 'Profile updated');
    }

    /** Ganti password; wajib memasukkan password lama */
    public function updatePassword(Request $r)
    {
        $d = $r->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'min:6', 'confirmed'],
        ], [
            'current_password.current_password' => 'Current password is incorrect.',
            'required' => 'This field is required.',
            'min' => 'Password must be at least 6 characters.',
            'confirmed' => 'Password confirmation does not match.',
        ]);
        $r->user()->update(['password' => $d['password']]);
        return redirect()->route('settings')->with('ok', 'Password updated');
    }
}
