<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!--<title>{{$title}}</title>-->
<title>{{ __('message.welcome') }}</title>

  <meta name="robots" content="{{ $meta_robots ?? 'noindex,nofollow' }}">
<script src="{{ asset('js/tailwindcss3.4.17.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/jquery-3.6.0.min.js') }}?v={{ time() }}"></script>

<script src="{{ asset('js/main.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/uiInteractions.js') }}?v={{ time() }}"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link rel="stylesheet" href="{{ asset('fontawesome-free-6.4.0-web/css/all.min.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('web/inter.css') }}?v={{ time() }}">
<style>
body {
font-family: 'Inter', sans-serif;
}

</style>
@section('title', $title)
</head>
<body class="bg-gray-50">

<!-- Dashboard Page -->
<div id="dashboard-page" class="min-h-screen flex">
@include('components.sidebar')
 <!-- Main Content -->
 <div class="flex-1 overflow-auto">
 <!-- Header -->
@include('components.header')
<!-- Dashboard Content -->
<main class="flex-1 p-6">
<div class="max-w-7xl mx-auto">
<h1 class="text-2xl font-semibold text-gray-900">Dashboard</h1>

<div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
<div class="bg-white overflow-hidden shadow rounded-lg">
<div class="px-4 py-5 sm:p-6">
<div class="flex items-center">
<div class="flex-shrink-0 bg-emerald-100 rounded-md p-3">
<i class="fas fa-boxes text-emerald-600 text-xl"></i>
</div>
<div class="ml-5 w-0 flex-1">
<dl>
<dt class="text-sm font-medium text-gray-500 truncate">Total Barang</dt>
<dd>
<div class="text-lg font-semibold text-gray-900">{{$data['count_items'] }}</div>
</dd>
</dl>
</div>
</div>
</div>
<div class="bg-gray-50 px-4 py-4 sm:px-6">
<div class="text-sm">
<a href="/list-of-items" class="font-medium text-emerald-600 hover:text-emerald-500"> Lihat semua </a>
</div>
</div>
</div>

<div class="bg-white overflow-hidden shadow rounded-lg">
<div class="px-4 py-5 sm:p-6">
<div class="flex items-center">
<div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
<i class="fas fa-arrow-down text-blue-600 text-xl"></i>
</div>
<div class="ml-5 w-0 flex-1">
<dl>
<dt class="text-sm font-medium text-gray-500 truncate">Stok Masuk (Bulanan)</dt>
<dd>
<div class="text-lg font-semibold text-gray-900">{{$data['stock_in_month'] }}</div>
</dd>
</dl>
</div>
</div>
</div>
<div class="bg-gray-50 px-4 py-4 sm:px-6">
<div class="text-sm">
<a href="/stock-report" class="font-medium text-blue-600 hover:text-blue-500"> Lihat detail </a>
</div>
</div>
</div>
 
 
<div class="bg-white overflow-hidden shadow rounded-lg">
<div class="px-4 py-5 sm:p-6">
<div class="flex items-center">
<div class="flex-shrink-0 bg-amber-100 rounded-md p-3">
<i class="fas fa-arrow-up text-amber-600 text-xl"></i>
</div>
<div class="ml-5 w-0 flex-1">
<dl>
<dt class="text-sm font-medium text-gray-500 truncate">Stok Keluar (Bulanan)</dt>
<dd>
<div class="text-lg font-semibold text-gray-900">{{$data['stock_out_month'] }}</div>
</dd>
</dl>
</div>
</div>
</div>
<div class="bg-gray-50 px-4 py-4 sm:px-6">
<div class="text-sm">
<a href="/stock-report" class="font-medium text-amber-600 hover:text-amber-500"> Lihat detail </a>
</div>
</div>
</div>

<div class="bg-white overflow-hidden shadow rounded-lg">
<div class="px-4 py-5 sm:p-6">
<div class="flex items-center">
<div class="flex-shrink-0 bg-purple-100 rounded-md p-3">
<i class="fas fa-dollar-sign text-purple-600 text-xl"></i>
</div>
<div class="ml-5 w-0 flex-1">
<dl>
<dt class="text-sm font-medium text-gray-500 truncate">Nilai Inventori</dt>
<dd>
<div class="text-lg font-semibold text-gray-900">{{$data['inventory_value'] }}</div>
</dd>
</dl>
</div>
</div>
</div>
<div class="bg-gray-50 px-4 py-4 sm:px-6">
<div class="text-sm">
<a href="/stock-report" class="font-medium text-purple-600 hover:text-purple-500"> Lihat laporan </a>
</div>
</div>
</div>
</div>

<div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-2">
<!-- Pemasukan vs Pengeluaran -->
<div class="bg-white overflow-hidden shadow rounded-lg">
<div class="px-4 py-5 sm:p-6">
<h3 class="text-lg leading-6 font-medium text-gray-900">Pemasukan vs Pengeluaran</h3>
<div class="mt-4 h-64">
<canvas id="incomeChart" class="w-full h-full"></canvas>
</div>
</div>
</div>

@php
    $labels = array_keys($data['income_expense']);
    $income = array_map(fn($d) => (float) $d['income'], $data['income_expense']);
    $expense = array_map(fn($d) => (float) $d['expense'], $data['income_expense']);
@endphp

<script>
const ctx = document.getElementById('incomeChart').getContext('2d');

const incomeChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [
            {
                label: 'Pemasukan',
                data: @json($income),
                backgroundColor: 'rgba(16, 185, 129, 0.7)',
                borderColor: 'rgba(16, 185, 129, 1)',
                borderWidth: 1
            },
            {
                label: 'Pengeluaran',
                data: @json($expense),
                backgroundColor: 'rgba(239, 68, 68, 0.7)',
                borderColor: 'rgba(239, 68, 68, 1)',
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const label = context.dataset.label || '';
                        const value = context.parsed.y; // ✅ Gunakan parsed.y, bukan raw
                        return `${label}: Rp ${new Intl.NumberFormat('id-ID').format(value)}`;
                    }
                }
            },
            legend: {
                position: 'top',
                labels: {
                    color: '#374151',
                    font: {
                        size: 14
                    }
                }
            },
            title: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                    },
                    color: '#6B7280'
                },
                grid: {
                    color: '#E5E7EB'
                }
            },
            x: {
                ticks: {
                    color: '#6B7280'
                },
                grid: {
                    color: '#F3F4F6'
                }
            }
        }
    }
});
</script>


<div class="bg-white overflow-hidden shadow rounded-lg">
    <div class="px-4 py-5 sm:p-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Barang Terpopuler</h3>

        <div class="mt-4 space-y-4">
            @php
                $bgColors = ['bg-emerald-100', 'bg-blue-100', 'bg-amber-100', 'bg-gray-100', 'bg-purple-100'];
                $textColors = ['text-emerald-600', 'text-blue-600', 'text-amber-600', 'text-gray-600', 'text-purple-600'];
            @endphp

            @forelse ($data['items_popular'] as $index => $item)
                @php
                    $bg = $bgColors[$index] ?? 'bg-gray-100';
                    $text = $textColors[$index] ?? 'text-gray-600';
                    $growthValue = floatval(str_replace(['%', '+'], '', $item['growth']));
                    $growthColor = $growthValue >= 0 ? 'text-emerald-600' : 'text-red-600';
                @endphp

                <div class="flex items-center">
                    <div class="w-8 h-8 {{ $bg }} rounded-full flex items-center justify-center {{ $text }} font-bold">
                        {{ $index + 1 }}
                    </div>
                    <div class="ml-4 flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $item['name'] }}</p>
                        <p class="text-xs text-gray-500">{{ $item['terjual'] }} terjual</p>
                    </div>
                    <div class="text-sm font-medium {{ $growthColor }}">{{ $item['growth'] }}</div>
                </div>
            @empty
                <div class="text-center text-sm text-gray-500 py-8">
                    Tidak ada data
                </div>
            @endforelse
        </div>
    </div>
</div>


</div>

<div class="mt-8 bg-white shadow rounded-lg overflow-hidden">
    <div class="px-4 py-5 sm:px-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Aktivitas Terbaru</h3>
    </div>
    <div class="border-t border-gray-200">
        <ul class="divide-y divide-gray-200">
            @forelse ($data['recent_activities'] as $activity)
                @php
                    switch (true) {
                        case str_contains($activity['title'], 'Stok Masuk'):
                            $bgColor = 'bg-emerald-100';
                            $iconClass = 'fas fa-arrow-down text-emerald-600';
                            break;

                        case str_contains($activity['title'], 'Stok Keluar'):
                            $bgColor = 'bg-amber-100';
                            $iconClass = 'fas fa-arrow-up text-amber-600';
                            break;

                        case str_contains($activity['title'], 'Barang Baru'):
                            $bgColor = 'bg-blue-100';
                            $iconClass = 'fas fa-plus text-blue-600';
                            break;

                        case str_contains($activity['title'], 'Backup Data'):
                            $bgColor = 'bg-purple-100';
                            $iconClass = 'fas fa-file-archive text-purple-600';  
                            break;

                        default:
                            $bgColor = 'bg-gray-100';
                            $iconClass = 'fas fa-info-circle text-gray-600';
                            break;
                    }
                @endphp

                <li class="p-4 sm:p-6">
                    <div class="flex items-center">
                        <div class="{{ $bgColor }} rounded-full p-2 flex items-center justify-center w-8 h-8">
                            <i class="{{ $iconClass }}"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-900 ">{{ $activity['title'] }}</p>
                            <p class="text-xs text-gray-500">{{ $activity['desc'] }}</p>
                        </div>
                        <div class="text-xs text-gray-400">{{ $activity['time'] }}</div>
                    </div>
                </li>
            @empty
                <li class="p-6 text-center text-sm text-gray-500">
                    Tidak ada data
                </li>
            @endforelse
        </ul>
    </div>
</div>

</div>
</main>
</div>

</div>

</body>
</html>

