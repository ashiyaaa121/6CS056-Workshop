
<x-layouts.app title="Login">
    <div class="auth-page">
        <h2>Welcome Back</h2>

        <form action="/login" method="POST">
            @csrf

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
                    placeholder="Enter your password" required>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn">Login</button>
        </form>

        <p class="auth-link">
            Don't have an account?
            <a href="/register">Register here</a>
        </p>
    </div>
</x-layouts.app>
