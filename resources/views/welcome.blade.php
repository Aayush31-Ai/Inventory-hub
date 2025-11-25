<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Inventory Hub | Smart Stock Management</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />


    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-black">

    <!-- Navbar -->
    <nav class="w-full flex flex-col sm:flex-row justify-between p-5 border-b border-gray-300">
        <h1 class="text-2xl font-bold mb-3 sm:mb-0">Inventory<span class="text-amber-700">Hub</span></h1>

        <a href="{{ route(Auth::check() ? 'dashboard' : 'login') }}"
            class="px-5 py-2 bg-amber-700 text-white rounded-md font-medium hover:bg-amber-800 hover:scale-101 transition-all duration-300 ease-in-out shadow-md hover:shadow-lg">

            {{ Auth::check() ? 'Dashboard' : 'Login' }} </a>


    </nav>

    <!-- Hero Section -->
    <section class="flex flex-col items-center px-4 py-10 md:py-10">
        <div class="w-full max-w-6xl flex flex-col md:flex-row items-center">
            <!-- Left Text -->
            <div class="w-full md:w-1/2 mb-10 md:mb-0 md:pr-10 text-center md:text-left">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Manage Your Inventory <span class="text-amber-700">Smarter</span> & Faster
                </h1>

                <p class="text-gray-600 text-lg mb-8 max-w-lg mx-auto md:mx-0">
                    InventoryHub helps businesses track stock, monitor product movement, avoid shortages,
                    and boost productivity — all from one clean, powerful dashboard.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="{{ route(Auth::check() ? 'dashboard' : 'login') }}"
                        class="px-6 py-3 bg-amber-700 text-white rounded-md font-medium hover:bg-amber-800 hover:scale-105 transition-all duration-300 ease-in-out shadow-md hover:shadow-lg">
                        {{ Auth::check() ? 'Go to Dashboard' : 'Get Started' }}
                    </a>
                </div>
            </div>

            <!-- Right Image -->
            <div class="w-full md:w-1/2 flex justify-center">
                <img class="max-w-full h-auto" src="{{ Vite::asset('public/assets/hero.svg') }}"
                    alt="Inventory System" />
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="px-4 py-10 md:py-16 bg-gray-100">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold mb-10 text-center">Why Choose InventoryHub?</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">

                <div
                    class="p-6 bg-white shadow-md rounded-xl border border-gray-200 hover:shadow-xl transition-shadow duration-300 ease-in-out hover:-translate-y-1">
                    <h3 class="text-xl font-semibold mb-3">Live Stock Tracking</h3>
                    <p class="text-gray-600">
                        Monitor stock levels in real-time and avoid overstock or shortages.
                    </p>
                </div>

                <div
                    class="p-6 bg-white shadow-md rounded-xl border border-gray-200 hover:shadow-xl transition-shadow duration-300 ease-in-out hover:-translate-y-1">
                    <h3 class="text-xl font-semibold mb-3">Product Categorization</h3>
                    <p class="text-gray-600">
                        Easily organize and group your items into categories for smooth management.
                    </p>
                </div>

                <div
                    class="p-6 bg-white shadow-md rounded-xl border border-gray-200 hover:shadow-xl transition-shadow duration-300 ease-in-out hover:-translate-y-1">
                    <h3 class="text-xl font-semibold mb-3">Data Visualization</h3>
                    <p class="text-gray-600">
                        Gain insights with charts and reports on stock status and product movement.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="w-full text-center py-6 border-t border-gray-300 mt-10">
        <p class="text-gray-600">© 2025 InventoryHub. All Rights Reserved.</p>
    </footer>

</body>

</html>
