<x-main-layout>
    <div class="container section" style="display: flex; justify-content: center; padding-top: 4rem;">
        <div class="card" style="width: 100%; max-width: 450px; padding: 2.5rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); border: 1px solid #e2e8f0;">
            <h2 class="text-center mb-2" style="font-weight: 700; color: var(--primary);">Welcome Back</h2>
            <p class="text-center text-muted" style="margin-bottom: 2rem;">Sign in to your account</p>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="john@example.com" value="{{ old('email') }}" required autofocus>
                    @error('email') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                    @error('password') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.95rem; color: #666; cursor: pointer;">
                        <input type="checkbox" name="remember" style="width: 16px; height: 16px;"> Remember me
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" style="font-size: 0.95rem; color: var(--secondary); font-weight: 500;">Forgot Password?</a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In</button>
            </form>

            <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #eee;">
                <p style="color: #666; font-size: 1rem;">
                    Don't have an account? 
                    <a href="{{ route('register') }}" style="color: var(--secondary); font-weight: 600; text-decoration: none;">Register here</a>
                </p>
            </div>
        </div>
    </div>
</x-main-layout>
