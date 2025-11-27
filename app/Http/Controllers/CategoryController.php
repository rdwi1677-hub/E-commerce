<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua kategori, diurutkan secara hierarkis.
     */
    public function index()
    {
        // Ambil semua kategori, urutkan berdasarkan nama
        $categories = Category::with('parent')
            ->orderBy('parent_id')
            ->orderBy('name')
            ->get();
            
        // Catatan: Untuk struktur hierarkis yang kompleks di view, 
        // Anda mungkin perlu memproses data ini lebih lanjut.

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk membuat kategori baru.
     */
    public function create()
    {
        // Ambil kategori utama (parent) untuk opsi dropdown
        // Kita hanya ingin kategori yang bisa dijadikan parent
        $parentCategories = Category::whereNull('parent_id')->orderBy('name')->get();

        return view('categories.create', compact('parentCategories'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan kategori baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Data
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('categories', 'slug')],
            'parent_id' => ['nullable', 'exists:categories,id'], // Memastikan parent_id ada di tabel categories
        ], [
            'name.unique' => 'Nama kategori ini sudah ada.',
            'parent_id.exists' => 'Kategori induk tidak valid.',
        ]);

        // 2. Proses Slug (Jika slug kosong, buat dari nama)
        $slug = $request->input('slug') ? \Str::slug($request->input('slug')) : \Str::slug($request->input('name'));

        // 3. Simpan ke Database
        Category::create([
            'name' => $request->input('name'),
            'slug' => $slug,
            'parent_id' => $request->input('parent_id'), // Bisa null jika kategori utama
        ]);

        // 4. Redirect
        return redirect()->route('categories.index')->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail satu kategori (biasanya tidak digunakan untuk kategori, 
     * tetapi bisa digunakan untuk menampilkan halaman produk berdasarkan kategori ini).
     */
    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        // Contoh: Ambil produk yang terkait dengan kategori ini
        // $products = $category->products()->paginate(12);

        return view('categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit kategori.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        
        // Ambil kategori lain sebagai opsi parent, kecuali kategori itu sendiri dan child-nya
        $parentCategories = Category::where('id', '!=', $id)
            ->whereNull('parent_id') // Filter hanya kategori utama
            ->orderBy('name')
            ->get();

        return view('categories.edit', compact('category', 'parentCategories'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui kategori di database.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        // 1. Validasi Data
        $request->validate([
            // Rule unique di sini mengecualikan ID kategori yang sedang diupdate
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($category->id)],
            'parent_id' => ['nullable', 'exists:categories,id'],
        ]);
        
        // 2. Proses Slug
        $slug = $request->input('slug') ? \Str::slug($request->input('slug')) : \Str::slug($request->input('name'));

        // 3. Update Database
        $category->update([
            'name' => $request->input('name'),
            'slug' => $slug,
            'parent_id' => $request->input('parent_id'),
        ]);

        // 4. Redirect
        return redirect()->route('categories.index')->with('success', 'Kategori "' . $category->name . '" berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus kategori dari database.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        // Opsi: Tambahkan pengecekan apakah ada produk atau subkategori yang menggunakan kategori ini
        if ($category->products()->count() > 0 || $category->children()->count() > 0) {
            return redirect()->route('categories.index')->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk atau subkategori.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}