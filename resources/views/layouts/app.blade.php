<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'InventoryHub')</title>

    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />

 <meta name="description" content="Inventory Hub helps small businesses manage stock, monitor sales, and boost productivity using a clean, powerful, and multi-user dashboard.">

    <meta name="keywords" content="inventory management, stock control, laravel inventory, product tracking, Product Management, stock software">

    <link rel="canonical" href="https://www.yourinventoryhubdomain.com/">

    <meta name="author" content="Aayush Pal">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/logo.png') }}">


    @vite(['resources/css/app.css'])
    <style>
        /* Collapsed sidebar styles — keep here so Tailwind purge doesn't remove runtime-only classes */
        #sidebar {
            transition: width .25s ease, padding .25s ease;
        }

        #sidebar.collapsed {
            width: 5rem !important;
            padding-left: .5rem !important;
            padding-right: .5rem !important;
            height: auto !important;
        }

        #sidebar.collapsed .sidebar-label {
            display: none !important;
        }

        #sidebar.collapsed .sidebar-link {
            justify-content: center !important;
        }

        /* main content spacing override when sidebar collapsed on md+ */
        @media (min-width: 768px) {
            main {
                margin-left: 5rem;
                transition: margin .25s ease;
            }
            #sidebar.collapsed ~ main {
                margin-left: 5rem !important;
            }
        }
        /* Ensure document fills viewport to avoid black uncovered areas */
        html, body {
            height: 100%;
        }

        /* Make sidebar always full viewport height */
        #sidebar {
            min-height: 100vh;
        }

        /* Ensure main content at least fills viewport height */
        main {
            min-height: 100vh;
            background: transparent;
        }

        /* Overlay explicit color to avoid unexpected opacity results */
        #mobile-overlay {
            background: rgba(0,0,0,0.35);
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-900 overflow-x-hidden">

    <div class="flex min-h-screen relative overflow-hidden">

        <!-- MOBILE MENU BUTTON -->
        <button id="sidebar-toggle"
            class="md:hidden fixed top-4 left-4 z-50 p-2 rounded-lg bg-white shadow-lg border border-gray-200">
            <i class="ri-menu-line text-xl"></i>
        </button>

        <!-- SIDEBAR -->
        <aside id="sidebar"
            class="w-64 bg-white h-screen border-r border-gray-200 px-6 py-8 fixed md:static md:translate-x-0 transform -translate-x-full transition-all duration-300 ease-in-out z-40 top-0 left-0">

            <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold sidebar-label">Inventory <span class="text-amber-600">Hub</span></h1>


                <div class="flex items-center space-x-2">
                    <button id="sidebar-collapse-toggle" aria-expanded="true"
                        class="hidden md:inline-flex items-center p-1 rounded-lg hover:bg-gray-100" title="Toggle sidebar">
                        <i class="ri-arrow-left-s-line text-xl"></i>
                    </button>

                    <button id="sidebar-close" class="md:hidden p-1 rounded-lg hover:bg-gray-100">
                        <i class="ri-close-line text-xl"></i>
                    </button>
                </div>
            </div>

            <nav class="flex flex-col space-y-2 text-lg">
                <a href="{{ route('dashboard') }}"
                    class="sidebar-link flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-amber-100 hover:text-amber-700 transition">
                    <i class="ri-layout-2-line text-xl"></i>
                    <span class="sidebar-label">Dashboard</span>
                </a>

                <a href="{{ route('products') }}"
                    class="sidebar-link flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-amber-100 hover:text-amber-700 transition">
                    <i class="ri-archive-line text-xl"></i>
                    <span class="sidebar-label">Products</span>
                </a>

                <a href="{{route('categories')}}"
                    class="sidebar-link flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-amber-100 hover:text-amber-700 transition">
                    <i class="ri-store-line text-xl"></i>
                    <span class="sidebar-label">Categories</span>
                </a>

            </nav>

            <!-- Logout Button -->
            <div class="absolute bottom-6 left-6 right-6">
                <form method="POST" action="{{ route('auth.logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-red-100 hover:text-red-700 transition w-full text-left text-lg text-red-600">
                        <i class="ri-logout-box-line text-xl"></i>
                        <span class="sidebar-label">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- SINGLE MOBILE OVERLAY -->
        <div id="mobile-overlay"
            class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden md:hidden"></div>

        <!-- MAIN CONTENT -->
        <main class="flex-1 h-screen overflow-y-auto p-6 md:p-10 ml-0 md:ml-64 transition-all duration-300">
            @yield('content')
        </main>

    </div>

  <script>
document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebar-toggle'); // mobile open
    const closeBtn = document.getElementById('sidebar-close'); // mobile close
    const overlay = document.getElementById('mobile-overlay');
    const collapseBtn = document.getElementById('sidebar-collapse-toggle'); // desktop collapse
    const main = document.querySelector('main');
    const sidebarLabels = document.querySelectorAll('.sidebar-label');
    const sidebarLinks = document.querySelectorAll('.sidebar-link');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
        if (toggleBtn) toggleBtn.classList.add('hidden');
        if (closeBtn) closeBtn.classList.remove('hidden');
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
        if (toggleBtn) toggleBtn.classList.remove('hidden');
        if (closeBtn) closeBtn.classList.add('hidden');
    }

    function setCollapsed(collapsed) {
        if (collapsed) {
            sidebar.classList.add('collapsed');
            sidebarLabels.forEach(s => s.classList.add('hidden'));
            if (collapseBtn) {
                collapseBtn.innerHTML = "<i class='ri-arrow-right-s-line text-xl'></i>";
                collapseBtn.setAttribute('aria-expanded', 'false');
            }
        } else {
            sidebar.classList.remove('collapsed');
            sidebarLabels.forEach(s => s.classList.remove('hidden'));
            if (collapseBtn) {
                collapseBtn.innerHTML = "<i class='ri-arrow-left-s-line text-xl'></i>";
                collapseBtn.setAttribute('aria-expanded', 'true');
            }
        }
        try { localStorage.setItem('sidebar-collapsed', collapsed ? '1' : '0'); } catch (e) {}
    }

    // initialize collapsed state from localStorage (desktop only effect)
    try {
        const stored = localStorage.getItem('sidebar-collapsed');
        if (stored === '1') {
            setCollapsed(true);
        }
    } catch (e) {
        // ignore storage errors
    }

    // ensure close button is hidden initially on mobile until sidebar opens
    if (closeBtn) closeBtn.classList.add('hidden');

    if (collapseBtn) {
        collapseBtn.addEventListener('click', () => {
            const currently = localStorage.getItem('sidebar-collapsed') === '1';
            setCollapsed(!currently);
        });
    }

    if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (overlay) overlay.addEventListener('click', closeSidebar);

    // close mobile sidebar on ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeSidebar();
    });
});
</script>

</body>

</html>
