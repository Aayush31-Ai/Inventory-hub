<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Inventory Hub | Smart Stock Management Dashboard</title>

    <meta name="description" content="Inventory Hub helps small businesses manage stock, monitor sales, and boost productivity using a clean, powerful, and multi-user dashboard.">

    <meta name="keywords" content="inventory management, stock control, laravel inventory, product tracking, Product Management, stock software">

    <link rel="canonical" href="https://www.yourinventoryhubdomain.com/">

    <meta name="author" content="Aayush Pal">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/logo.png') }}">


    <meta name="theme-color" content="#cc6633"> <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-amber-50 via-white to-orange-50 text-gray-900 min-h-screen">

    <!-- Navbar -->
    <nav class="w-full flex flex-col sm:flex-row justify-between items-center px-6 md:px-12 lg:px-20 py-4 bg-white/80 backdrop-blur-sm border-b border-gray-200 shadow-sm sticky top-0 z-50">
        <h1 class="text-2xl md:text-3xl font-bold mb-3 sm:mb-0">
            <span class="bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent">Inventory</span><span class="text-gray-800">Hub</span>
        </h1>

        <a href="{{ route(Auth::check() ? 'dashboard' : 'login') }}"
            class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-lg font-medium hover:from-amber-700 hover:to-orange-700 hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
            <i class="ri-dashboard-line text-lg"></i>
            <span>{{ Auth::check() ? 'Dashboard' : 'Login' }}</span>
        </a>
    </nav>

    <!-- Hero Section -->
    <section class="relative h-[calc(100vh-73px)] flex items-center px-6 md:px-12 lg:px-20 overflow-hidden">
        <!-- Background decoration -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-amber-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-orange-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse" style="animation-delay: 1s;"></div>
        </div>

        <div class="max-w-7xl mx-auto w-full flex flex-col lg:flex-row items-center gap-8 lg:gap-12 relative z-10">
            <!-- Left Text -->
            <div class="flex-1 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-amber-100 text-amber-700 rounded-full text-sm font-medium mb-4 animate-fade-in">
                    <i class="ri-sparkling-fill"></i>
                    <span>Smart Inventory Management</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-bold leading-tight mb-4">
                    Manage Your Inventory <span class="bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent">Smarter</span> & Faster
                </h1>

                <p class="text-gray-600 text-base md:text-lg mb-6 max-w-2xl mx-auto lg:mx-0">
                    InventoryHub helps businesses track stock, monitor product movement, avoid shortages, and boost productivity — all from one clean, powerful dashboard.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                    <a href="{{ route(Auth::check() ? 'dashboard' : 'login') }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-xl font-semibold hover:from-amber-700 hover:to-orange-700 hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200">
                        <i class="ri-rocket-line text-lg"></i>
                        <span>{{ Auth::check() ? 'Go to Dashboard' : 'Get Started Free' }}</span>
                    </a>
                    <a href="#features"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white text-gray-700 rounded-xl font-semibold border-2 border-gray-200 hover:border-amber-600 hover:text-amber-600 hover:shadow-lg transform hover:-translate-y-1 transition-all duration-200">
                        <i class="ri-play-circle-line text-lg"></i>
                        <span>Learn More</span>
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 mt-8 max-w-md mx-auto lg:mx-0">
                    <div class="text-center lg:text-left">
                        <div class="text-2xl font-bold text-amber-600">99%</div>
                        <div class="text-xs text-gray-600">Accuracy</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="text-2xl font-bold text-amber-600">24/7</div>
                        <div class="text-xs text-gray-600">Tracking</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="text-2xl font-bold text-amber-600">Fast</div>
                        <div class="text-xs text-gray-600">Setup</div>
                    </div>
                </div>
            </div>

            <!-- Right Image -->
            <div class="flex-1 flex justify-center lg:justify-end">
                <div class="relative w-full max-w-lg">
                    <div class="absolute inset-0 bg-gradient-to-br from-amber-400 to-orange-400 rounded-3xl blur-2xl opacity-10"></div>
                    <img class="relative w-full h-auto drop-shadow-2xl"
                         src="{{ Vite::asset('public/assets/hero.svg') }}"
                         alt="Inventory System" />
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="px-6 md:px-12 lg:px-20 py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-amber-100 text-amber-700 rounded-full text-sm font-medium mb-4">
                    <i class="ri-award-fill"></i>
                    <span>Features</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-4">Why Choose InventoryHub?</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">Everything you need to manage your inventory efficiently in one place</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                <div class="group p-8 bg-gradient-to-br from-white to-amber-50 shadow-lg rounded-2xl border border-gray-100 hover:shadow-2xl hover:border-amber-200 transition-all duration-300 hover:-translate-y-2">
                    <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-bar-chart-box-line text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Live Stock Tracking</h3>
                    <p class="text-gray-600">
                        Monitor stock levels in real-time and avoid overstock or shortages with instant alerts and notifications.
                    </p>
                </div>

                <div class="group p-8 bg-gradient-to-br from-white to-orange-50 shadow-lg rounded-2xl border border-gray-100 hover:shadow-2xl hover:border-orange-200 transition-all duration-300 hover:-translate-y-2">
                    <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-price-tag-3-line text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Product Categorization</h3>
                    <p class="text-gray-600">
                        Easily organize and group your items into categories for smooth management and quick access.
                    </p>
                </div>

                <div class="group p-8 bg-gradient-to-br from-white to-amber-50 shadow-lg rounded-2xl border border-gray-100 hover:shadow-2xl hover:border-amber-200 transition-all duration-300 hover:-translate-y-2">
                    <div class="w-14 h-14 bg-gradient-to-br from-amber-600 to-yellow-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-pie-chart-line text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Data Visualization</h3>
                    <p class="text-gray-600">
                        Gain insights with interactive charts and reports on stock status and product movement trends.
                    </p>
                </div>

                <div class="group p-8 bg-gradient-to-br from-white to-blue-50 shadow-lg rounded-2xl border border-gray-100 hover:shadow-2xl hover:border-blue-200 transition-all duration-300 hover:-translate-y-2">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-search-line text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Smart Search</h3>
                    <p class="text-gray-600">
                        Find any product instantly with powerful search and filtering capabilities across your entire inventory.
                    </p>
                </div>

                <div class="group p-8 bg-gradient-to-br from-white to-green-50 shadow-lg rounded-2xl border border-gray-100 hover:shadow-2xl hover:border-green-200 transition-all duration-300 hover:-translate-y-2">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-smartphone-line text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Mobile Friendly</h3>
                    <p class="text-gray-600">
                        Access your inventory anytime, anywhere with our fully responsive design optimized for all devices.
                    </p>
                </div>

                <div class="group p-8 bg-gradient-to-br from-white to-purple-50 shadow-lg rounded-2xl border border-gray-100 hover:shadow-2xl hover:border-purple-200 transition-all duration-300 hover:-translate-y-2">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-shield-check-line text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Secure & Reliable</h3>
                    <p class="text-gray-600">
                        Your data is protected with enterprise-grade security and automatic backups for peace of mind.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Product Showcase Section -->
    <section class="px-6 md:px-12 lg:px-20 py-16 md:py-24 bg-gradient-to-br from-gray-50 to-amber-50">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <!-- Left: Image -->
                <div class="flex-1 order-2 lg:order-1">
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-br from-amber-400 to-orange-400 rounded-2xl blur-3xl opacity-20"></div>
                        <img src="{{ asset('assets/prdouct.png') }}"
                             alt="Product Management Dashboard"
                             class="relative rounded-2xl shadow-2xl border-4 border-white w-full md:h-80 h-auto">
                    </div>
                </div>

                <!-- Right: Content -->
                <div class="flex-1 order-1 lg:order-2 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-amber-100 text-amber-700 rounded-full text-sm font-medium mb-4">
                        <i class="ri-lightbulb-flash-line"></i>
                        <span>See It In Action</span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">
                        Manage Products with <span class="bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent">Ease</span>
                    </h2>

                    <p class="text-gray-600 text-lg mb-8">
                        Our intuitive dashboard makes it simple to add, edit, and track all your products. View stock levels, pricing, and categories at a glance.
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="ri-check-line text-xl text-white"></i>
                            </div>
                            <div class="text-left">
                                <h4 class="font-semibold text-gray-800 mb-1">Quick Product Entry</h4>
                                <p class="text-gray-600 text-sm">Add new products in seconds with our streamlined form interface</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-red-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="ri-check-line text-xl text-white"></i>
                            </div>
                            <div class="text-left">
                                <h4 class="font-semibold text-gray-800 mb-1">Real-time Updates</h4>
                                <p class="text-gray-600 text-sm">See changes instantly across your entire inventory system</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-amber-600 to-yellow-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="ri-check-line text-xl text-white"></i>
                            </div>
                            <div class="text-left">
                                <h4 class="font-semibold text-gray-800 mb-1">Advanced Filtering</h4>
                                <p class="text-gray-600 text-sm">Find exactly what you need with powerful search and filter tools</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <a href="{{ route(Auth::check() ? 'dashboard' : 'login') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-xl font-semibold hover:from-amber-700 hover:to-orange-700 hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200">
                            <span>Try It Now</span>
                            <i class="ri-arrow-right-line text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="px-6 md:px-12 lg:px-20 py-16 md:py-24 bg-gradient-to-br from-amber-600 via-orange-600 to-red-600 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
        </div>
        <div class="max-w-4xl mx-auto text-center relative z-10">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">Ready to Transform Your Inventory?</h2>
            <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                Join hundreds of businesses already managing their inventory smarter with InventoryHub
            </p>
            <a href="{{ route(Auth::check() ? 'dashboard' : 'login') }}"
                class="inline-flex items-center gap-2 px-10 py-5 bg-white text-amber-700 rounded-xl font-bold text-lg hover:bg-gray-50 hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-200">
                <i class="ri-arrow-right-circle-line text-2xl"></i>
                <span>{{ Auth::check() ? 'Go to Dashboard' : 'Start Free Today' }}</span>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="w-full bg-gray-900 text-gray-400 px-6 md:px-12 lg:px-20 py-12">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h3 class="text-2xl font-bold text-white mb-4">
                        <span class="text-amber-500">Inventory</span>Hub
                    </h3>
                    <p class="text-gray-400">
                        Smart inventory management for modern businesses.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="#features" class="hover:text-amber-500 transition-colors">Features</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-amber-500 transition-colors">Login</a></li>
                        <li><a href="{{ route('dashboard') }}" class="hover:text-amber-500 transition-colors">Dashboard</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Connect</h4>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition-colors">
                            <i class="ri-twitter-fill text-xl"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition-colors">
                            <i class="ri-github-fill text-xl"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition-colors">
                            <i class="ri-linkedin-fill text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center">
                <p class="text-gray-500">© 2025 InventoryHub. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

</body>

</html>
