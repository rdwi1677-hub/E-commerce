<?php

namespace App\Http\Controllers;

use App\Models\Product; 
use App\Models\Category;
use App\Models\Transaksi; 
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Untuk query data grafik

class HomeController extends Controller
{
    /**
     * Tampilkan dashboard aplikasi.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // 1. Data Total 
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalTransaksi = Transaksi::count();
        $totalUsers = User::count(); 

        // 2. Data Grafik Transaksi (Total Transaksi 6 Bulan Terakhir)
        // Pastikan nama variabelnya adalah $transactionsData
        $transactionsData = DB::table('transaksi')
            ->select(
                DB::raw('MONTHNAME(created_at) as month_name'),
                DB::raw('COUNT(id) as count')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month_name')
            ->orderByRaw('MIN(created_at)')
            ->pluck('count', 'month_name');

        // Pastikan nama variabelnya adalah $transactionLabels dan $transactionValues
        $transaksiLabels = $transactionsData->keys();
        $transaksiValues = $transactionsData->values();

        // 3. Data Grafik User (Total User yang Bergabung 6 Bulan Terakhir)
        $usersData = DB::table('users')
            ->select(
                DB::raw('MONTHNAME(created_at) as month_name'),
                DB::raw('COUNT(id) as count')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month_name')
            ->orderByRaw('MIN(created_at)')
            ->pluck('count', 'month_name');

        $userLabels = $usersData->keys();
        $userValues = $usersData->values();

        // 4. Kirim semua data ke view menggunakan compact()
        return view('home', compact(
            'totalProducts', 
            'totalCategories', 
            'totalTransaksi', 
            'totalUsers',
            'transaksiLabels', // <--- Variabel ini sekarang terdefinisi dengan benar
            'transaksiValues',
            'userLabels',
            'userValues'
        ));
    }
}