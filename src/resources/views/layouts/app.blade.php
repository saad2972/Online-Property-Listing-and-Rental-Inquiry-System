<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'HomeVista') }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body>
    <header>
        <div class="container navbar">
            <a href="{{ url('/') }}" class="logo">
                <i class="fas fa-home"></i> HomeVista
            </a>
            
            <ul class="nav-links">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ route('properties.index') }}">Properties</a></li>
                <li><a href="#">About Us</a></li>
            </ul>

            <div class="auth-buttons" style="position: relative;" x-data="{ open: false }">
                <button @click="open = !open" @click.away="open = false" class="btn-login" style="background: none; border: none; cursor: pointer; display: flex; align-items: center; gap: 0.5rem;">
                    <span>{{ Auth::user()->name }}</span>
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar" style="width: 35px; height: 35px; rounded-full; object-fit: cover; border-radius: 50%;">
                    @else
                        <i class="fas fa-user-circle" style="font-size: 1.5rem;"></i>
                    @endif
                    <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
                </button>

                <!-- Dropdown -->
                <div x-show="open" style="position: absolute; top: 100%; right: 0; background: white; min-width: 200px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; z-index: 1000; display: none;" :style="{ display: open ? 'block' : 'none' }">
                    <a href="{{ route('my-inquiries.index') }}" style="display: block; padding: 0.75rem 1rem; color: #333; border-bottom: 1px solid #eee;">
                        <i class="fas fa-envelope" style="width: 20px;"></i> My Inquiries
                    </a>
                    <a href="{{ route('wishlist.index') }}" style="display: block; padding: 0.75rem 1rem; color: #333; border-bottom: 1px solid #eee;">
                        <i class="fas fa-heart" style="width: 20px;"></i> Wishlist
                    </a>
                    <a href="{{ route('profile.edit') }}" style="display: block; padding: 0.75rem 1rem; color: #333; border-bottom: 1px solid #eee;">
                        <i class="fas fa-cog" style="width: 20px;"></i> Settings
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="display: block; width: 100%; text-align: left; padding: 0.75rem 1rem; background: none; border: none; font-size: 1rem; font-family: inherit; cursor: pointer; color: #dc3545;">
                            <i class="fas fa-sign-out-alt" style="width: 20px;"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer>
        <div class="container footer-grid">
            <div class="footer-col">
                <div class="logo" style="color:white; margin-bottom:1rem;">
                    <i class="fas fa-home"></i> HomeVista
                </div>
                <p>Your trusted partner in finding the perfect home.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ route('properties.index') }}">Properties</a></li>
                    <li><a href="#">About Us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Connect</h4>
                <div style="display:flex; gap:1rem; font-size:1.5rem;">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
        <div class="bottom-bar">
            &copy; {{ date('Y') }} HomeVista. All Rights Reserved.
        </div>
    </footer>
</body>
</html>
