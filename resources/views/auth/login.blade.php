
<x-layouts.app title="Login">

    <div class="w-full max-w-md mx-auto">

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

            <h2 class="text-2xl font-bold text-gray-900 text-center mb-6">
                Welcome Back
            </h2>

            <form action="/login" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="email"
                           class="block text-sm font-medium text-gray-700 mb-1">
                        Email Address
                    </label>

                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="Enter your email"
                           required
                           class="block w-full border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password"
                           class="block text-sm font-medium text-gray-700 mb-1">
                        Password
                    </label>

                    <input type="password" id="password" name="password"
                           placeholder="Enter your password"
                           required
                           class="block w-full border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">

                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer">
                    Login
                </button>
            </form>

            <p class="text-sm text-gray-600 text-center mt-6">
                Don't have an account?
                <a href="/register" class="text-blue-600 hover:underline">
                    Register here
                </a>
            </p>

        </div>
    </div>

</x-layouts.app>
