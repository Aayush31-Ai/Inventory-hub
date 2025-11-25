<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register | InventoryHub</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-white text-black">

    <!-- Main container -->
    <div class="flex items-center justify-center min-h-screen px-4">

        <!-- Card -->
        <div class="w-full max-w-md bg-white border border-gray-300 rounded-xl shadow-lg p-8">

            <!-- Header -->
            <h1 class="text-3xl font-bold text-center mb-2">
                Create an <span class="text-amber-700">Account</span>
            </h1>

            <p class="text-center text-gray-600 mb-8">
                Join InventoryHub and start managing smartly
            </p>

            <!-- Register Form -->
            <form action="{{route('auth.register')}}" method="POST">
                @csrf

                <!-- Name -->
                <div class="mb-5">
                    <label class="block text-gray-700 font-medium mb-2">Name</label>
                    <input
                        type="text"
                        name="name"
                        class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-700"
                        placeholder="Enter your full name"
                        required>
                </div>

                <!-- Email -->
                <div class="mb-5">
                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-700"
                        placeholder="Enter your email"
                        required>
                </div>

                <!-- Password -->
                <div class="mb-5">
                    <label class="block text-gray-700 font-medium mb-2">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-700"
                        placeholder="Create a strong password"
                        required>
                </div>

                <!-- Register Button -->
                <button
                    type="submit"
                    class="w-full bg-amber-700 hover:bg-amber-800 transition-all text-white py-3 rounded-lg font-semibold">
                    Register
                </button>

            </form>

            <!-- Bottom -->
            <p class="text-center text-gray-600 mt-6 text-sm">
                Already have an account?
                <a href="/login" class="text-amber-700 hover:underline">Login</a>
            </p>

        </div>
    </div>

</body>
</html>
