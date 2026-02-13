<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khmer Beauty Store - សម្រស់ធម្មជាតិ</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Hanuman:wght@400;700&family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-pink: #ff9a9e;
            --deep-pink: #d63384;
            --soft-bg: #fff0f5;
            --dark-text: #2c3e50;
        }

        body { 
            font-family: 'Poppins', 'Hanuman', sans-serif; 
            background-color: #fdfbfb;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        h1, h2, h3, .navbar-brand {
            font-family: 'Playfair Display', 'Hanuman', serif;
        }

        /* Navbar Styling */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .navbar-brand {
            font-size: 24px;
            background: -webkit-linear-gradient(45deg, #d63384, #ff9a9e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            transition: transform 0.3s;
        }
        .navbar-brand:hover { transform: scale(1.05); }

        .nav-link {
            font-size: 16px;
            color: #555 !important;
            margin: 0 10px;
            position: relative;
            transition: color 0.3s;
        }

        .nav-link:hover, .active-nav {
            color: var(--deep-pink) !important;
        }

        /* Cool Underline Animation */
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 5px;
            left: 0;
            background-color: var(--deep-pink);
            transition: width 0.3s;
        }

        .nav-link:hover::after, .active-nav::after {
            width: 100%;
        }

        /* Admin Button Style */
        .btn-admin {
            background: linear-gradient(45deg, #2c3e50, #4ca1af);
            color: white !important;
            border-radius: 25px;
            padding: 8px 20px;
            font-size: 14px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            color: white !important;
        }
        .btn-admin::after { display: none; } 

        /* Footer */
        footer {
            background-color: #212529;
            margin-top: auto;
            position: relative;
            overflow: hidden;
        }
        footer::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 5px;
            background: linear-gradient(90deg, #ff9a9e, #d63384, #ff9a9e);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                🌸 KHMER BEAUTY
            </a>
            
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active-nav' : '' }}" href="{{ route('home') }}">ទំព័រដើម</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.products') ? 'active-nav' : '' }}" href="{{ route('user.products') }}">ផលិតផល</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.promotions') ? 'active-nav' : '' }}" 
                        href="{{ route('user.promotions') }}">
                        ប្រូម៉ូសិន
                        </a>
                    </li>
                    
                    <li class="nav-item mx-2">
                        <a class="nav-link position-relative d-flex align-items-center justify-content-center" href="{{ route('cart.index') }}">
                            <i class="bi bi-bag-heart fs-4"></i>
                            
                            @if(session('cart') && count(session('cart')) > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light shadow-sm" style="font-size: 0.6rem; margin-left: -5px; margin-top: 5px;">
                                    {{ count(session('cart')) }}
                                    <span class="visually-hidden">items in cart</span>
                                </span>
                            @endif
                        </a>
                    </li>

                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        @auth
                            {{-- បើ Login ហើយ (មិនថា Admin ឬ User) បង្ហាញឈ្មោះ --}}
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle btn-admin d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-2">
                                    
                                    {{-- បើជា Admin បង្ហាញប៊ូតុង Dashboard --}}
                                    @if(Auth::user()->role == 'admin')
                                        <li><a class="dropdown-item py-2" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                                    @endif

                                    <li><a class="dropdown-item py-2" href="#"><i class="bi bi-person-lines-fill me-2"></i> Profile</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item py-2 text-danger fw-bold">
                                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            {{-- បើមិនទាន់ Login បង្ហាញប៊ូតុង Login --}}
                            <a class="nav-link btn-admin" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login / Register
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4 container flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm animate-fade-in" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-white py-5">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-4 text-center text-md-start">
                    <h4 class="fw-bold mb-3" style="color: #ff9a9e;">🌸 Khmer Beauty</h4>
                    <p class="text-secondary text-white-50 small">
                        ផ្តល់ជូននូវផលិតផលសម្រស់គុណភាពខ្ពស់ នាំចូលដោយផ្ទាល់ និងមានការធានាត្រឹមត្រូវ។
                    </p>
                </div>
                <div class="col-md-4 text-center">
                    <h5 class="fw-bold mb-3">ទំនាក់ទំនង</h5>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" class="text-white fs-5 hover-scale"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white fs-5 hover-scale"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white fs-5 hover-scale"><i class="bi bi-telegram"></i></a>
                    </div>
                </div>
                <div class="col-md-4 text-center text-md-end">
                    <p class="mb-0 text-white-50 small">&copy; {{ date('Y') }} Khmer Beauty Store.</p>
                    <p class="mb-0 text-white-50 small">All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <style>
        .hover-scale { transition: transform 0.2s; }
        .hover-scale:hover { transform: scale(1.2); color: #ff9a9e !important; }
        
        .animate-fade-in { animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>