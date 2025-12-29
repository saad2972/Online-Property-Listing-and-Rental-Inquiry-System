<x-main-layout>
    <div class="container section" style="display: flex; justify-content: center; padding-top: 2rem;">
        <div class="card" style="width: 100%; max-width: 600px; padding: 2.5rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); border: 1px solid #e2e8f0;">
            <h2 class="text-center mb-2" style="font-weight: 700; color: var(--primary);">Create Account</h2>
            <p class="text-center text-muted" style="margin-bottom: 2rem;">Join HomeVista today.</p>
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label">First Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                        @error('name') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                        @error('last_name') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    @error('email') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Contact Number (Optional)</label>
                    <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number') }}">
                    @error('contact_number') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required autocomplete="new-password">
                        @error('password') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                        @error('password_confirmation') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Create Account</button>
            </form>

            <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #eee;">
                <p style="color: #666; font-size: 1rem;">
                    Already have an account? 
                    <a href="{{ route('login') }}" style="color: var(--secondary); font-weight: 600; text-decoration: none;">Sign in here</a>
                </p>
            </div>
        </div>
    </div>
</x-main-layout>