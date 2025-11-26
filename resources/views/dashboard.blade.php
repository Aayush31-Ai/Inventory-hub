@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <!-- Page Heading -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <h1 class="text-2xl mt-10 md:mt-0 sm:text-3xl font-bold">Dashboard</h1>
        <a href="{{route('product.form')}}" class="w-full sm:w-auto">
            <button class="w-full sm:w-auto bg-amber-600 py-3 px-4 rounded-xl hover:bg-amber-700 text-white text-base sm:text-lg font-bold">Add Product</button>
        </a>
    </div>

    <!-- Top Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8 sm:mb-10">

        <!-- Total Products -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow border border-gray-200">
            <p class="text-sm sm:text-base text-gray-500">Total Products</p>
            <h2 class="text-2xl sm:text-3xl font-bold mt-2">{{$totalProducts}}</h2>
        </div>

        <!-- Low Stock -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow border border-gray-200">
            <p class="text-sm sm:text-base text-gray-500">Low Stock Items</p>
            <h2 class="text-2xl sm:text-3xl font-bold mt-2">{{isset($totalLowStock) ? $totalLowStock : 0  }}</h2>
        </div>

        <!-- Suppliers -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow border border-gray-200 sm:col-span-2 lg:col-span-1">
            <p class="text-sm sm:text-base text-gray-500">Total Categories</p>
            <h2 class="text-2xl sm:text-3xl font-bold mt-2">{{$totalCategories}}</h2>
        </div>

    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-8 sm:mb-10">

        <!-- Line Chart: Monthly Products -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow border border-gray-200">
            <h2 class="text-lg sm:text-xl font-semibold mb-4">Products Added (Monthly)</h2>
            <div class="w-full overflow-x-auto">
                <canvas id="lineChart" width="320" height="180" style="max-width:100%;height:auto;"></canvas>
            </div>
        </div>

        <!-- Doughnut Chart: Stock Status -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow border border-gray-200">
            <h2 class="text-lg sm:text-xl font-semibold mb-4">Stock Status Overview</h2>
            <div class="w-full flex justify-center">
                <canvas id="doughnutChart" width="240" height="240" style="max-width:100%;height:auto;"></canvas>
            </div>
        </div>

    </div>

    <!-- Recent Products Table -->
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow border border-gray-200">
        <h2 class="text-lg sm:text-xl font-semibold mb-4">Recent Products</h2>

        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b text-gray-500">
                        <th class="py-2">Product</th>
                        <th class="py-2">Description</th>
                        <th class="py-2">Category</th>
                        <th class="py-2">Stock</th>
                        <th class="py-2">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentProducts as $product)
                        <tr class="border-b">
                            <td class="py-3">{{$product->product_name}}</td>
                            <td>{{$product->description}}</td>
                            <td>{{$product->category->category_name}}</td>
                            <td>{{$product->stock_quantity}}</td>
                            <td>${{$product->price}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="md:hidden space-y-3">
            @foreach ($recentProducts as $product)
                <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                    <h3 class="font-semibold text-gray-900 mb-2">{{$product->product_name}}</h3>
                    <p class="text-sm text-gray-600 mb-2">{{$product->description}}</p>
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div>
                            <span class="text-gray-500">Category:</span>
                            <span class="text-gray-900 ml-1">{{$product->category->category_name}}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Stock:</span>
                            <span class="text-gray-900 ml-1">{{$product->stock_quantity}}</span>
                        </div>
                        <div class="col-span-2">
                            <span class="text-gray-500">Price:</span>
                            <span class="text-gray-900 ml-1 font-semibold">${{$product->price}}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Charts Script -->
    <script>
        // Line Chart
        const lineLabels = @json($lineLabels);
        const lineData = @json($lineData);
        const donutLabels = @json($donutLabels);
        const donutData = @json($donutData);
        const lineCtx = document.getElementById('lineChart').getContext('2d');
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: lineLabels,
                datasets: [{
                    label: 'Products Added',
                    data: lineData,
                    borderColor: '#0d9488', // amber-600
                    backgroundColor: 'rgba(20, 184, 166, 0.2)',
                    tension: 0.3,
                    fill: true
                }],
                reponsive: true,
                maintainAspectRatio: false
            }
        });

        // Doughnut Chart
        const doughnutCtx = document.getElementById('doughnutChart').getContext('2d');
        new Chart(doughnutCtx, {
            type: 'doughnut',
            data: {
                labels: donutLabels,
                datasets: [{
                    data: donutData,
                    backgroundColor: ['#f87171', '#fbbf24', '#4ade80'],
                }]
            }
        });
        console.log(@json($recentProducts));
    </script>

@endsection
