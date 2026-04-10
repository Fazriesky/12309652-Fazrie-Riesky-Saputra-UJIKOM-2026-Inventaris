<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management of SMK Wikrama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" height="60">
            </a>
            <div class="d-flex ms-auto">
                <button type="button" class="btn btn-login" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <h1 class="hero-title">Inventory Management of<br>SMK Wikrama</h1>
                    <p class="hero-subtitle">Management of incoming and outgoing items at SMK Wikrama Bogor.</p>
                </div>
            </div>
            <div class="illustration-container">
                <img src="https://images.unsplash.com/photo-1586953208448-b95a79798f07?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Inventory Management Illustration">
            </div>
        </div>
    </section>

    <!-- System Flow Section -->
    <section class="system-flow-section">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Our system flow</h2>
                <p class="section-subtitle">Our inventory system workflow</p>
            </div>

            <div class="row g-4 text-center">
                <div class="col-lg-3 col-md-6">
                    <div class="flow-card">
                        <div class="flow-img-wrapper" style="background-color: #040723;">
                            <img src="https://images.unsplash.com/photo-1586953208448-b95a79798f07?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Items Data">
                        </div>
                        <h6 class="flow-title">Items Data</h6>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="flow-card">
                        <div class="flow-img-wrapper" style="background-color: #fbb006;">
                            <img src="https://images.unsplash.com/photo-1565793298595-6a879b1d9492?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Management Technician">
                        </div>
                        <h6 class="flow-title">Management Technician</h6>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="flow-card">
                        <div class="flow-img-wrapper" style="background-color: #b9b3e6;">
                            <img src="https://images.unsplash.com/photo-1494412651409-8963ce7935a7?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Managed Lending">
                        </div>
                        <h6 class="flow-title">Managed Lending</h6>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="flow-card">
                        <div class="flow-img-wrapper" style="background-color: #65ceaa;">
                            <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="All Can Borrow">
                        </div>
                        <h6 class="flow-title">All Can Borrow</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row justify-content-around">
                <div class="col-lg-3 col-md-4 mb-4 mb-lg-0">
                    <div class="footer-logo">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" height="60">
                    </div>
                    <p>smkwikrama@sch.id</p>
                    <p>001-7876-2876</p>
                </div>

                <div class="col-lg-3 col-md-4 mb-4 mb-lg-0">
                    <h5>Our Guidelines</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="#">Terms</a></li>
                        <li class="mb-3"><a href="#" class="text-danger">Privacy policy</a></li>
                        <li class="mb-3"><a href="#">Cookie Policy</a></li>
                        <li><a href="#">Discover</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4">
                    <h5>Our address</h5>
                    <p>Jalan Wangun Tengah</p>
                    <p>Sindangsari</p>
                    <p class="mb-4">Jawa Barat</p>

                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="social-icon">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <x-modal id="loginModal" title="Login">
        @if ($errors->any())
            <div class="custom-error-banner">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-4">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Email" autofocus>
                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="mb-4 position-relative">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Password">
                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="d-flex gap-2 mt-4 mt-2">
                <button type="button" class="btn btn-close-modal" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-submit">Submit</button>
            </div>
        </form>
    </x-modal>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @if(session('showLoginModal') || $errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var myModal = new bootstrap.Modal(document.getElementById('loginModal'));
            myModal.show();
        });
    </script>
    @endif
</body>
</html>
