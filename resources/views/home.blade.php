@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrasi - Bootstrap 5</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-light">

<div class="container py-4">

    <!-- HEADER -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h1 class="h3 fw-bold">Dashboard Administrasi</h1>
            <p class="text-muted">Ringkasan cepat dan visualisasi performa sistem.</p>

            <div class="alert alert-primary d-flex align-items-center mt-3">
                <i class="fas fa-check-circle me-2"></i>
                <span>Selamat datang! Anda telah login.</span>
            </div>
        </div>
    </div>

    <!-- METRIC CARDS -->
    <div class="row g-4">

        <!-- Total Produk -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted text-uppercase">Total Produk</small>
                        <h2 class="fw-bold mt-1">29</h2>
                    </div>
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary">
                        <i class="fas fa-box fs-3"></i>
                    </div>
                </div>
                <div class="card-footer bg-primary bg-opacity-10 text-primary">
                    <a href="#" class="text-decoration-none fw-semibold">Lihat Detail <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- Total Kategori -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted text-uppercase">Total Kategori</small>
                        <h2 class="fw-bold mt-1">5</h2>
                    </div>
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 text-success">
                        <i class="fas fa-tags fs-3"></i>
                    </div>
                </div>
                <div class="card-footer bg-success bg-opacity-10 text-success">
                    <a href="#" class="text-decoration-none fw-semibold">Lihat Detail <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted text-uppercase">Total Transaksi</small>
                        <h2 class="fw-bold mt-1">150</h2>
                    </div>
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3 text-warning">
                        <i class="fas fa-exchange-alt fs-3"></i>
                    </div>
                </div>
                <div class="card-footer bg-warning bg-opacity-10 text-warning">
                    <a href="#" class="text-decoration-none fw-semibold">Lihat Detail <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- Total User -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted text-uppercase">Total User</small>
                        <h2 class="fw-bold mt-1">60</h2>
                    </div>
                    <div class="rounded-circle bg-info bg-opacity-10 p-3 text-info">
                        <i class="fas fa-users fs-3"></i>
                    </div>
                </div>
                <div class="card-footer bg-info bg-opacity-10 text-info">
                    <a href="#" class="text-decoration-none fw-semibold">Lihat Detail <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

    </div>

    <!-- CHARTS -->
    <div class="row mt-4 g-4">

        <!-- BAR CHART -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0"><i class="fas fa-chart-bar me-2 text-primary"></i>Grafik Transaksi</h5>
                    <p class="text-muted small mb-0">Transaksi 6 bulan terakhir.</p>
                </div>
                <div class="card-body">
                    <canvas id="transactionChart" height="150"></canvas>
                </div>
            </div>
        </div>

        <!-- LINE CHART -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0"><i class="fas fa-user-plus me-2 text-success"></i>Grafik Registrasi User</h5>
                    <p class="text-muted small mb-0">User baru per bulan.</p>
                </div>
                <div class="card-body">
                    <canvas id="userChart" height="150"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- CHART SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    // Data Dummy
    const months = ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const transaksi = [30, 45, 60, 50, 75, 90];
    const users = [5, 8, 12, 10, 15, 20];

    // Transaction Bar Chart
    new Chart(document.getElementById('transactionChart'), {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Jumlah Transaksi',
                data: transaksi,
                backgroundColor: 'rgba(255, 193, 7, .7)',
                borderColor: 'rgb(255, 193, 7)',
                borderWidth: 1
            }]
        },
        options: { responsive: true }
    });

    // User Line Chart
    new Chart(document.getElementById('userChart'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'User Baru',
                data: users,
                borderColor: 'rgb(13, 202, 240)',
                backgroundColor: 'rgba(13, 202, 240, .2)',
                borderWidth: 3,
                tension: .4,
                fill: true
            }]
        },
        options: { responsive: true }
    });

});
</script>

</body>
</html>
@endsection