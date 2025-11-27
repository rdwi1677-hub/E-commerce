<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TransaksiController extends Controller
{
    // TransaksiController.php
public function index(Request $request)
{
    $query = \App\Models\Transaksi::query();

    // 1. Filter Tanggal
    if ($request->filled('from')) {
        $query->whereDate('created_at', '>=', $request->from);
    }

    if ($request->filled('to')) {
        $query->whereDate('created_at', '<=', $request->to);
    }

    // 2. Pencarian ID/Nama Customer
    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->where(function($q) use ($searchTerm) {
            // Coba cari berdasarkan ID (numerik)
            if (is_numeric($searchTerm)) {
                $q->where('id', $searchTerm);
            }
            // Selalu tambahkan pencarian berdasarkan nama customer
            $q->orWhere('nama_customer', 'like', '%' . $searchTerm . '%');
        });
    }

    $transaksi = $query->latest()->get(); // Atau paginate()

    return view('transaksi.index', compact('transaksi'));
}

    // ==========================
    // SHOW DETAIL TRANSAKSI
    // ==========================
    public function show($id)
    {
        $transaksi = Transaksi::with('detail.product')->findOrFail($id);

       $produkListByTransaksi = DB::table('products')
    ->join('detail_transaksi', 'products.id', '=', 'detail_transaksi.product_id')
    ->where('detail_transaksi.transaksi_id', $id)
    ->select('products.name', 'detail_transaksi.subtotal', 'products.price','detail_transaksi.qty')
    ->get();


return view('transaksi.show', compact('transaksi', 'produkListByTransaksi'));

    }

    public function destroy($id)
{
    // Hapus detail transaksi dulu jika perlu (foreign key)
    DetailTransaksi::where('transaksi_id', $id)->delete();

    // Hapus transaksi
    Transaksi::findOrFail($id)->delete();

    return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus');
}

    // ==========================
    // STORE TRANSAKSI
    // ==========================
    public function store(Request $request)
    {
        // dd($request->all());

        // Validasi
        $validated = $request->validate([
            'nama_customer'    => 'nullable|string|max:255',
            'grand_total'      => 'nullable|numeric',
            'discount'         => 'nullable|numeric|min:0',
            'jenis_discount'   => ['nullable', Rule::in(['rupiah','persen'])],
            'before_discount'  => 'nullable|numeric|min:0',
            'shipping'         => 'nullable|numeric|min:0',
            'payment_method'   => 'required|string|max:50',
            'pph'              => 'nullable|numeric|min:0',
            'cart_json'        => 'required|string',
        ]);

        // Ambil keranjang
        $cart = json_decode($request->cart_json, true);

        if (!is_array($cart) || count($cart) === 0) {
            return back()->with('error','Keranjang kosong.');
        }

        // Olah item
        $items = [];
        foreach ($cart as $c) {
            $items[] = [
                'product_id' => $c['id'],
                'price'      => $c['harga'],
                'qty'        => $c['qty'],
                'subtotal'   => $c['harga'] * $c['qty'],
            ];
        }

        $before = array_sum(array_column($items, 'subtotal'));

        // Hitung diskon
        $rawDiskon = $request->discount ?? 0;

        if ($request->jenis_discount == 'persen') {
            $diskon = ($rawDiskon / 100) * $before;
        } else {
            $diskon = $rawDiskon;
        }

        $pph      = $request->pph ?? 0;
        $shipping = $request->shipping ?? 0;

        $grandTotal = $before - $diskon + $pph + $shipping;

        // Simpan transaksi
        $transaksi = Transaksi::create([
            'nama_customer'   => $request->nama_customer ?? 'Umum',
            'grand_total'     => $grandTotal,
            'payment_method'  => $request->payment_method,
            'pph'             => $pph,
            'discount'        => $rawDiskon,
            'jenis_discount'  => $request->jenis_discount ?? 'rupiah',
            'before_discount' => $before,
            'shipping'        => $shipping,
        ]);

        // Simpan detail transaksi
        foreach ($items as $it) {
            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'product_id'   => $it['product_id'],
                'qty'          => $it['qty'],
                'price'        => $it['price'],
                'subtotal'     => $it['subtotal'],
            ]);
        }

        return redirect()->route('transaksi.show', $transaksi->id)
            ->with('success', 'Transaksi berhasil disimpan!');
    }
}