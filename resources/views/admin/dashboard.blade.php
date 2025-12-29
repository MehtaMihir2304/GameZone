@extends('admin.layout')

@section('content')

    <style>
        body {
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            background-size: 400% 400%;
            animation: gradientMove 15s ease infinite;
            font-family: 'Orbitron', sans-serif;
            color: #fff;
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        h2,
        .card-title {
            color: #ff6a00;
        }

        .card {
            background-color: rgba(0, 0, 0, 0.85) !important;
            border: 1px solid #00ffe0;
            box-shadow: 0 0 15px #00ffe0;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 0 25px #00ffe0;
        }

        .card-text {
            color: #ffffff;
        }

        canvas {
            background-color: #111;
            border: 1px solid #1e00ff;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 0 10px #00ffe0;
        }

        .alert-success {
            background-color: #00c9a740;
            border-left: 5px solid #00ffe0;
            color: #00ffe0;
            font-weight: bold;
        }

        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap');
    </style>

    <div class="container mt-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                🎉 {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <h2 class="mb-4 text-center">🎮 Welcome to GameZone Admin Dashboard</h2>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">📦 Total Products</h5>
                        <p class="card-text fs-3">{{ $productCount }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">🧾 Total Orders</h5>
                        <p class="card-text fs-3">{{ $orderCount }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">📊 Monthly Orders Overview</h5>
                <canvas id="orderChart" height="100"></canvas>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('orderChart')?.getContext('2d');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($months) !!},
                    datasets: [{
                        label: 'Orders',
                        data: {!! json_encode($orderData) !!},
                        fill: true,
                        backgroundColor: 'rgba(0, 255, 255, 0.1)',
                        borderColor: '#00ffe0',
                        tension: 0.4,
                        pointBackgroundColor: '#00ffe0',
                        pointBorderColor: '#000',
                        pointRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#00ffe0'
                            }
                        },
                    },
                    scales: {
                        x: {
                            ticks: { color: '#ffffff' },
                            grid: { color: '#444' }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#ffffff' },
                            grid: { color: '#444' }
                        }
                    }
                }
            });
        } else {
            console.warn('Chart canvas not found');
        }

        // 🎉 Optional desktop notification (only if granted)
            document.addEventListener("DOMContentLoaded", function () {
            if ("Notification" in window) {
                if (Notification.permission === "default") {
                Notification.requestPermission().then(permission => {
                    if (permission === "granted") {
                        showAdminNotification();
                    }
                });
                } else if (Notification.permission === "granted") {
                showAdminNotification();
                }
            }

            function showAdminNotification() {
                const notification = new Notification("🎮 Welcome to GameZone Admin!", {
                body: "You're now managing the admin panel at GameZone.",
            icon: "{{ asset('images/logo.png') }}", // Your app icon
                });

                // Close notification after 5 seconds (5000 milliseconds)
                setTimeout(() => {
                notification.close();
                }, 5000);
            }
        });

    </script>
@endsection