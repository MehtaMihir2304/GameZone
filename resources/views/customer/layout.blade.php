<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'GameZone | Customer')</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">



    <!-- Bootstrap JS (required for modal) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <!-- CSRF -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Firebase SDK -->
    <script src="https://www.gstatic.com/firebasejs/9.6.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.6.1/firebase-messaging-compat.js"></script>

    <style>
        /* Neon Video Logo */
        .navbar-brand video {
            border-radius: 12px;
            box-shadow: 0 0 15px #00ffe0, 0 0 30px #00ffe0;
            transform: perspective(800px) rotateY(-5deg);
            transition: all 0.3s ease-in-out;
        }

        .navbar-brand video:hover {
            transform: perspective(800px) rotateY(0deg) scale(1.05);
            box-shadow: 0 0 25px #00ffe0, 0 0 40px #00ffe0;
        }

        .navbar-brand span {
            font-size: 1.2rem;
            font-family: 'Orbitron', sans-serif;
            text-shadow: 0 0 5px #00ffe0;
        }

        .navbar {
            box-shadow: 0 0 10px #00ffe0;
            background: linear-gradient(to right, #0f0c29, #302b63, #24243e);
        }

        .navbar .btn-outline-light {
            border-color: #00ffe0;
            color: #00ffe0;
            text-shadow: 0 0 3px #00ffe0;
        }

        .navbar .btn-outline-light:hover {
            background-color: #00ffe0;
            color: #000;
            box-shadow: 0 0 15px #00ffe0;
        }

        .navbar .badge {
            box-shadow: 0 0 10px #ff007f;
        }

        .navbar .text-warning {
            color: #ffcc00 !important;
            text-shadow: 0 0 3px #ffcc00;
        }

        .container {
            animation: fadeInUp 1.2s ease;
        }

        @keyframes fadeInUp {
            0% {
                transform: translateY(40px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>

</head>

<body data-customer-logged-in="{{ session('customer') ? '1' : '0' }}">

    @php
        use App\Models\Customer;
        use App\Models\Order;

        $customer = session('customer');
        if (!$customer && session('customer_id')) {
            $customer = Customer::find(session('customer_id'));
            session(['customer' => $customer]);
        }

        $cart = session('cart', []);
        $cartQuantity = 0;
        $totalPrice = 0;

        if (is_array($cart)) {
            foreach ($cart as $item) {
                $qty = $item['quantity'] ?? 1;
                $price = $item['price'] ?? 0;
                $cartQuantity += $qty;
                $totalPrice += $qty * $price;
            }
        }

        $orderCount = 0;
        $customerId = null;
        $customerName = null;

        if ($customer) {
            $customerId = is_array($customer) ? $customer['id'] : $customer->id;
            $customerName = is_array($customer) ? $customer['name'] : $customer->name;
            $orderCount = Order::where('customer_id', $customerId)->count();
        }
    @endphp

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
                <video autoplay loop muted playsinline
                    style="width: 70px; height: 70px; object-fit: cover; border-radius: 10%; box-shadow: 0 0 6px rgba(255,255,255,0.3);">
                    <source src="{{ asset('videos/1.mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <span class="ms-2 text-white fw-bold">CUSTOMER GAMEZONE</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('cart.view') }}"
                    class="btn btn-outline-light position-relative d-flex align-items-center gap-1">
                    <i class="bi bi-cart4 fs-5"></i>
                    @if($cartQuantity > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $cartQuantity }}
                        </span>
                    @endif
                    @if($totalPrice > 0)
                        <span class="text-white small">₹{{ number_format($totalPrice, 2) }}</span>
                    @endif
                </a>

                <a href="{{ route('customer.orders') }}"
                    class="btn btn-outline-light position-relative d-flex align-items-center gap-1">
                    <i class="bi bi-bag-check-fill fs-5"></i>
                    @if($orderCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info">
                            {{ $orderCount }}
                        </span>
                    @endif
                    <span class="text-warning small">Orders</span>
                </a>

                @if ($customerName)
                    <span class="text-white">
                        <i class="bi bi-person-circle"></i> {{ $customerName }}
                    </span>
                @endif

                <a href="{{ route('customer.logout') }}" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        @yield('content')

        <!-- Hidden token input (if needed by forms) -->
        <input type="hidden" id="fcm_token" name="fcm_token">
    </div>

    <!-- Firebase FCM Script -->
    <script>
        const firebaseConfig = {
            apiKey: "AIzaSyBVYQoXy4Os4Nd0onItAjB2VS--hzrqT-U",
            authDomain: "test1-5b3a5.firebaseapp.com",
            projectId: "test1-5b3a5",
            messagingSenderId: "683329976475",
            appId: "1:683329976475:web:dfa64b970c96563e4fae3e"
        };

        firebase.initializeApp(firebaseConfig);
        const messaging = firebase.messaging();

        function saveTokenToServer(token) {
            fetch("{{ route('customer.saveToken') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                },
                body: JSON.stringify({ fcm_token: token })
            })
                .then(res => res.json())
                .then(data => {
                    console.log("✅ FCM token saved:", data);
                })
                .catch(err => console.error("❌ Token save error:", err));
        }

        document.addEventListener("DOMContentLoaded", () => {
            if (document.body.dataset.customerLoggedIn === "1") {
                navigator.serviceWorker
                    .register('/firebase-messaging-sw.js')
                    .then((registration) => {
                        messaging.getToken({
                            vapidKey: "BBLUU0ck2carDbJdc_ZZcCzNDJe7hE_P5E_G54w4IbjTBNgw7rrWByt8Skc0CH6inJu-4H9d8mZLtrLb6uM5Esg",
                            serviceWorkerRegistration: registration
                        }).then((token) => {
                            console.log("✅ FCM Token:", token);
                            // Optionally send token to server
                            saveTokenToServer(token);
                        }).catch((err) => {
                            console.error("❌ FCM token error:", err);
                        });
                    }).catch((err) => {
                        console.error("❌ Service Worker registration failed:", err);
                    });
            }
        });

    </script>

</body>

</html>