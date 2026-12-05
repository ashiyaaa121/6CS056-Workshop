
<x-layouts.app title="Register">
    <div class="auth-page">
        <h2>Create Account</h2>

        <form action="/register" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter your full name" required>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email" required>
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Create a password" required>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirm your password" required>
            </div>

            <button type="submit" class="btn">Create Account</button>
        </form>

        <p class="auth-link">
            Already have an account?
            <a href="/login">Login here</a>
        </p>
    </div>
</x-layouts.app>
