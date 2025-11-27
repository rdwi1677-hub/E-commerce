<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    // Menampilkan semua user
    public function profile()
    {
    $user = Auth::user(); // ambil user yang sedang login
    return view('users.profile', compact('user'));
    }

    // Menampilkan form tambah user
    public function create()
    {
        return view('users.create');
    }

    // Menyimpan data user baru
    public function store(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users',
        'password' => 'required|min:6|confirmed',
        'photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // validasi gambar
    ]);

    // Inisialisasi path foto
    $photoPath = null;

    // Jika ada file foto diupload
    if ($request->hasFile('photo')) {
        // Simpan ke folder public/user
        $file     = $request->file('photo');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('user'), $fileName);

        // Simpan path relatif ke database (misal: user/namafile.jpg)
        $photoPath = 'user/' . $fileName;
    }

    // Simpan user baru
    User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'photo'    => $photoPath, // simpan path foto
    ]);

    return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
}

    // Menampilkan form edit user
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    // Memperbarui data user
    public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email,' . $user->id,
        'password' => 'nullable|min:6|confirmed',
        'photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // validasi gambar
        'remove_photo' => 'nullable|boolean', // optional: jika ingin tombol hapus foto
    ]);

    // Jika ada permintaan untuk menghapus foto (opsional)
    if ($request->filled('remove_photo') && $request->boolean('remove_photo')) {
        if (!empty($user->photo) && File::exists(public_path($user->photo))) {
            File::delete(public_path($user->photo));
        }
        $user->photo = null;
    }

    // Jika user mengupload foto baru
    if ($request->hasFile('photo')) {
        // Hapus foto lama bila ada
        if (!empty($user->photo) && File::exists(public_path($user->photo))) {
            File::delete(public_path($user->photo));
        }

        $file     = $request->file('photo');
        $fileName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('user'), $fileName);

        // Simpan path relatif
        $user->photo = 'user/' . $fileName;
    }

    // Update data lainnya
    $user->name = $request->name;
    $user->email = $request->email;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('users.index')->with('success', 'User berhasil diperbarui');
}
    // Menghapus user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }

    // Menampilkan form ubah password
    public function editPassword($id)
    {
        $user = User::findOrFail($id);
        return view('users.password_edit', compact('user'));
    }

    // Memperbarui password
    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        $user = User::findOrFail($id);

        // Cek apakah password lama sesuai
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()->route('users.index')->with('success', 'Password berhasil diperbarui');
    }

    // Menampilkan profil user yang sedang login
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    
    }
    public function show($id)
{
    // Ambil data user berdasarkan ID
    $user = User::findOrFail($id);

    // Kirim data ke view
    return view('users.show', compact('user'));
}

}
