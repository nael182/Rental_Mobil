<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;

class UserController extends Controller
{
    public function profile()
    {
        $user = auth()->user();
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user = auth()->user();
        $user->nama = $data['nama'];
        $user->email = $data['email'];
        if (!empty($data['password'])) {
            $user->password = bcrypt($data['password']);
        }
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    public function cars(Request $request)
    {
        $q = $request->query('q');
        $mobils = Mobil::where('status', 'tersedia')
            ->when($q, function ($builder) use ($q) {
                return $builder->where('nama_mobil', 'like', "%{$q}%")
                    ->orWhere('plat_nomor', 'like', "%{$q}%");
            })
            ->get();

        return view('user.cars', compact('mobils', 'q'));
    }

    public function carDetail($id)
    {
        $mobil = Mobil::findOrFail($id);
        return view('user.car_detail', compact('mobil'));
    }
}
