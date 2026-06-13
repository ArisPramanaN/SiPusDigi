<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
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
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $lastId   = User::where('role', 'member')->count() + 1;
        $memberId = '#MG-' . date('Y') . '-' . str_pad($lastId, 3, '0', STR_PAD_LEFT);

        $user = User::create([
            'name'                     => $request->name,
            'email'                    => $request->email,
            'password'                 => Hash::make($request->password),
            'role'                     => 'member',
            'member_id'                => $memberId,
            'membership_type'          => $request->membership_type,
            'tanggal_lahir'            => $request->tanggal_lahir,
            'jenis_kelamin'            => $request->jenis_kelamin,
            'telepon'                  => $request->telepon,
            'institusi'                => $request->institusi,
            'jurusan'                  => $request->jurusan,
            'nomor_identitas_akademik' => $request->nomor_identitas_akademik,
            'kelas'                    => $request->kelas,
            'jenjang'                  => $request->jenjang,
            'semester'                 => $request->semester,
            'mata_kuliah'              => $request->mata_kuliah,
            'alamat'                   => $request->alamat,
            'kelurahan'                => $request->kelurahan,
            'kecamatan'                => $request->kecamatan,
            'kota'                     => $request->kota,
            'provinsi'                 => $request->provinsi,
            'kode_pos'                 => $request->kode_pos,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return $user->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('home');
    }
}