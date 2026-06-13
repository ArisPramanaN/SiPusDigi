<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = User::where('role', 'member')
            ->when($request->search, fn($q) =>
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'email'           => ['required', 'email', 'unique:users'],
            'password'        => ['required', 'confirmed', Rules\Password::defaults()],
            'membership_type' => ['nullable', 'string'],
            'status'          => ['nullable', 'string'],
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $lastId   = User::where('role', 'member')->count() + 1;
        $memberId = '#MG-' . date('Y') . '-' . str_pad($lastId, 3, '0', STR_PAD_LEFT);

        $member = User::create([
            'name'                     => $request->name,
            'email'                    => $request->email,
            'password'                 => Hash::make($request->password),
            'role'                     => 'member',
            'membership_type'          => $request->membership_type ?? 'Reguler',
            'status'                   => $request->status ?? 'active',
            'member_id'                => $memberId,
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

        return redirect()->route('admin.members.success', $member)
            ->with('action', 'Anggota Ditambahkan');
    }

    public function show(User $member)
    {
        abort_if($member->role !== 'member', 404);
        return view('admin.members.show', compact('member'));
    }

    public function edit(User $member)
    {
        abort_if($member->role !== 'member', 404);
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, User $member)
    {
        abort_if($member->role !== 'member', 404);

        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email,' . $member->id],
            'password' => $request->filled('password')
                ? ['confirmed', Rules\Password::defaults()]
                : [],
        ], [
            'name.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique'   => 'Email sudah digunakan akun lain.',
        ]);

        $data = [
            'name'                     => $request->name,
            'email'                    => $request->email,
            'membership_type'          => $request->membership_type ?? $member->membership_type,
            'status'                   => $request->status ?? $member->status ?? 'active',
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
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $member->update($data);

        return redirect()->route('admin.members.success', $member)
            ->with('action', 'Data Diperbarui');
    }

    public function success(User $member)
    {
        abort_if($member->role !== 'member', 404);
        $action = session('action', 'Data Diperbarui');
        return view('admin.members.success', compact('member', 'action'));
    }

    public function destroy(User $member)
    {
        abort_if($member->role !== 'member', 404);

        $memberData = $member->only([
            'name', 'email', 'member_id', 'membership_type', 'status',
        ]);

        $member->delete();

        return redirect()->route('admin.members.delete-success')
            ->with('deleted_member', $memberData);
    }

    public function deleteSuccess()
    {
        $member = session('deleted_member');

        if (!$member) {
            return redirect()->route('admin.members.index');
        }

        return view('admin.members.delete-success', compact('member'));
    }
}