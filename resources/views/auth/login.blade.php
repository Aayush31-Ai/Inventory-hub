<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | InventoryHub</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-white text-black">

    <!-- Main container -->
    <div class="flex items-center justify-center min-h-screen px-4">

        <!-- Card -->
        <div class="w-full max-w-md bg-white border border-gray-300 rounded-xl shadow-lg p-8">

            <!-- Header -->
            <h1 class="text-3xl font-bold text-center mb-2">
                Inventory<span class="text-amber-700">Hub</span>
            </h1>

            <p class="text-center text-gray-600 mb-8">
                Login to manage your inventory
            </p>

            <!-- Login Form -->
            <form action="{{ route('auth.login') }}" method="POST">
                @csrf

                <!-- Email -->
                <div class="mb-5">
                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                    <input type="email" name="email"
                        class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-700"
                        placeholder="Enter your email" required>
                </div>

                <!-- Password -->
                <div class="mb-5">
                    <label class="block text-gray-700 font-medium mb-2">Password</label>
                    <input type="password" name="password"
                        class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-700"
                        placeholder="Enter your password" required>
                </div>
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-600 rounded-lg">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif


                <!-- Login Button -->
                <button type="submit"
                    class="w-full bg-amber-700 hover:bg-amber-800 transition-all text-white py-3 rounded-lg font-semibold">
                    Login
                </button>

            </form>

            <!-- Bottom -->
            <p class="text-center text-gray-600 mt-6 text-sm">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-amber-700 hover:underline">Register</a>
            </p>

        </div>
    </div>

</body>

</html>
