<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{$title}}</title>
<meta name="robots" content="{{ $meta_robots ?? 'noindex,nofollow' }}">
<script src="{{ asset('js/tailwindcss3.4.17.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/jquery-3.6.0.min.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/main.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/uiInteractions.js') }}?v={{ time() }}"></script>

<link rel="stylesheet" href="{{ asset('fontawesome-free-6.4.0-web/css/all.min.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('web/inter.css') }}?v={{ time() }}">
<style>
body {
font-family: 'Inter', sans-serif;
}

@media print {
  html, body {
    width: 210mm;
    height: 297mm;
    margin: 0;
    padding: 0;
    font-size: 14px; 
    background: white;
  }

  @page {
    size: A4;
    margin: 10mm; /* bebas atur margin sesuai kebutuhan */
  }

  #laporan-stok-page {
    min-height: auto !important;
    display: block !important;
    width: 100%;
  }

  main {
    padding: 0 !important;
  }

  .no-print {
    display: none !important;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    page-break-inside: auto;
  }

  tr {
    page-break-inside: avoid;
    page-break-after: auto;
  }

  thead {
    display: table-header-group;
  }

  tfoot {
    display: table-footer-group;
  }
}

</style>
</head>
<body class="bg-gray-50">
<!-- Laporan Stok Page -->
<div id="laporan-stok-page" class="min-h-screen flex">
@include('components.sidebar')
<!-- Main Content -->
<div class="flex-1 overflow-auto">
<!-- Header -->
@include('components.header')
<!-- Laporan Stok Content -->
<main class="flex-1 p-6">
<div class="max-w-7xl mx-auto">
<div class="md:flex md:items-center md:justify-between no-print">
<div class="flex-1 min-w-0">
<h1 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
Laporan Stok
</h1>
</div>
<div class="mt-4 flex md:mt-0 md:ml-4">
<button type="button" id="cetak-laporan" class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
<i class="fas fa-print mr-2"></i> Cetak Laporan
</button>
</div>
</div>

<!-- Filters -->
<div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg p-4 no-print">
<div class="grid grid-cols-1 gap-4 md:grid-cols-4">
<div>
<label for="periode" class="block text-sm font-medium text-gray-700">Periode</label>
<select id="periode" name="periode" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
<option value="hari-ini">Hari Ini</option>
<option value="minggu-ini">Minggu Ini</option>
<option value="bulan-ini" selected>Bulan Ini</option>
<option value="tahun-ini">Tahun Ini</option>
<option value="kustom">Kustom</option>
</select>
</div>
<div id="tanggal-mulai-container" class="hidden">
<label for="tanggal-mulai" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
<input type="date" name="tanggal-mulai" id="tanggal-mulai" class="mt-1 px-3 py-2 border rounded-md text-sm focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500 block w-full shadow-sm sm:text-sm border-gray-300">

</div>
<div id="tanggal-selesai-container" class="hidden">
<label for="tanggal-selesai" class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
<input type="date" name="tanggal-selesai" id="tanggal-selesai" class="mt-1 px-3 py-2 border rounded-md text-sm focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500 block w-full shadow-sm sm:text-sm border-gray-300">
</div>
<div>
<label for="kategori-laporan" class="block text-sm font-medium text-gray-700">Kategori</label>
<select id="kategori-laporan" name="kategori-laporan" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
<option selected disabled>Semua Kategori</option>

</select>
</div>
<div>
<label for="status-laporan" class="block text-sm font-medium text-gray-700">Status Stok</label>
<select id="status-laporan" name="status-laporan" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
<option value="">Semua Status</option>
<option value="tersedia">Tersedia</option>
<option value="menipis">Menipis</option>
<option value="habis">Habis</option>
</select>
</div>
</div>
<div class="mt-4 flex justify-end">
<button type="button" id="terapkan-filter" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
<i class="fas fa-filter mr-2"></i> Terapkan Filter
</button>
</div>
</div>

<!-- Summary Cards -->
<div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 no-print">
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
<div class="text-lg font-semibold text-gray-900">{{ $data['total_items'] }}</div>
</dd>
</dl>
</div>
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
<dt class="text-sm font-medium text-gray-500 truncate">Stok Masuk</dt>
<dd>
<div class="text-lg font-semibold text-gray-900">{{ $data['stock_in'] }} unit</div>
</dd>
</dl>
</div>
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
<dt class="text-sm font-medium text-gray-500 truncate">Stok Keluar</dt>
<dd>
<div class="text-lg font-semibold text-gray-900">{{ $data['stock_out'] }} unit</div>
</dd>
</dl>
</div>
</div>
</div>
</div>

<div class="bg-white overflow-hidden shadow rounded-lg">
<div class="px-4 py-5 sm:p-6">
<div class="flex items-center">
<div class="flex-shrink-0 bg-purple-100 rounded-md p-3">
<i class="fas fa-sync-alt text-purple-600 text-xl"></i>
</div>
<div class="ml-5 w-0 flex-1">
<dl>
<dt class="text-sm font-medium text-gray-500 truncate">Nilai Inventori</dt>
<dd>
<div class="text-lg font-semibold text-gray-900">{{$data['inventory_value']}}</div>
</dd>
</dl>
</div>
</div>
</div>
</div>
</div>

<!-- Laporan Table -->
<div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg print-full-width">
<div class="px-4 py-5 sm:px-6 flex justify-between items-center  gap-3">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Laporan Stok Barang
</h3>

<span class="text-sm text-gray-500" id="periodeFilter">
Periode: 1 Juli 2023 - 31 Juli 2023
		</span>

</div>
<div class="border-t border-gray-200">
<div class="overflow-x-auto">
	
<table class="min-w-full divide-y divide-gray-200">
<thead class="bg-gray-50">
<tr>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Barang</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori Barang</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"> Barang</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Awal</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Masuk</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Keluar</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Akhir</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider no-print">Aksi</th>
</tr>
</thead>

<tbody class="bg-white divide-y divide-gray-200" id="bodyReportStock">
@php
$total_stock = 0;
$total_stock_in = 0;
$total_stock_out = 0;
$total_stock_end = 0;
@endphp

@foreach ($data['stock_report'] as $item)
@php
    $stock_end = $item['stock'] + $item['stock_in'] - $item['stock_out'];

    $total_stock += $item['stock'];
    $total_stock_in += $item['stock_in'];
    $total_stock_out += $item['stock_out'];
    $total_stock_end += $stock_end;
@endphp

<tr data-filter="{{ $item['date'] }}"
>
	
    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
        {{ $item['code'] }}
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
        {{ $item['name'] }}
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
        {{ $item['category'] }}
    </td>
    <td class="px-6 py-4" data-img="storage/{{ $item['image_path'] }}">
        <img src="storage/{{ $item['image_path'] }}" alt="{{ $item['name'] }}" class="h-16 w-16 rounded-md" />
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
        {{ $item['stock'] }}
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
        {{ $item['stock_in'] }}
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
        {{ $item['stock_out'] }}
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
        {{ $stock_end }}
    </td>
   <td class="px-6 py-4 whitespace-nowrap text-sm font-medium no-print">
        <button 
            class="text-emerald-600 hover:text-emerald-900 view-history" 
            data-date="{{ $item['date'] }}" 
            data-name="{{ $item['name'] }}" 
            data-stock="{{ $item['stock'] }}" 
            data-id="{{ $item['code'] }}" 
            data-details='@json($item["details"])'>
            <i class="fas fa-history mr-1"></i> Riwayat
        </button>
    </td>
</tr>
@endforeach
</tbody>

<tfoot class="bg-gray-50">
<tr class="total-row">
<th colspan="4" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TOTAL</th>

<!--<th class="px-6 py-3 text-sm text-gray-900">{{ $total_stock }}</th>
<th class="px-6 py-3 text-sm text-gray-900">{{ $total_stock_in }}</th>
<th class="px-6 py-3 text-sm text-gray-900">{{ $total_stock_out }}</th>
<th class="px-6 py-3 text-sm text-gray-900">{{ $total_stock_end }}</th>
<th class="px-6 py-3"></th>-->

<th class="px-6 py-3 text-sm text-gray-900"></th>
<th class="px-6 py-3 text-sm text-gray-900"></th>
<th class="px-6 py-3 text-sm text-gray-900"></th>
<th class="px-6 py-3 text-sm text-gray-900"></th>
<th class="px-6 py-3"></th>



</tr>
</tfoot>

</table>

</div>
</div>
</div>

<!-- Modal Riwayat Stok -->
<div class="fixed z-10 inset-0 overflow-y-auto hidden no-print" id="riwayat-modal">
<div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
<div class="fixed inset-0 transition-opacity" aria-hidden="true">
<div class="absolute inset-0 bg-gray-500 opacity-75"></div>
</div>
<span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
<div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
<div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
<div class="sm:flex sm:items-start">
<div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-emerald-100 sm:mx-0 sm:h-10 sm:w-10">
<i class="fas fa-history text-emerald-600"></i>
</div>
<div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
<h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
Riwayat Stok - <span id="item-title"></span>
</h3>
<div class="mt-2">
<div class="overflow-x-auto">
<table class="min-w-full divide-y divide-gray-200">
<thead class="bg-gray-50">
<tr>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Akhir</th>
</tr>
</thead>
<tbody class="bg-white divide-y divide-gray-200" id="modalBody">

</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
<div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
<button type="button" id="tutup-riwayat" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring 2 focus:ring-offset-2 focus:ring-emerald-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
Tutup
</button>
</div>
</div>
</div>
</div>

</div>
</main>
</div>
</div>

<script>
$(document).ready(function() {
// View history button
$('.view-history').click(function() {
const date = $(this).data('date');
const name = $(this).data('name');
const stock = $(this).data('stock');
const data = $(this).data('details');

if(data.length === 0){
showToast("warning","History belum ada");
return;
};

$("#item-title").text(name);
$("#modalBody").html('');
data[date].forEach((item,id)=>{
$("#modalBody").append(`<tr>
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" id="date">${dateFormat(date)}</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full  ${(item.type==='keluar'?'bg-red-100 text-red-800':'bg-emerald-100 text-emerald-800')}" id="type">${item.type}</span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" id="qyt">${item.quantity}</td>
<td class="px-6 py-4 text-sm text-gray-500"id="desc">${item.description}</td>
<td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900" id="stockOut">
${(item.type==="masuk"?stock + item.quantity:stock - item.quantity)}
</td>
</tr>`);
});

$('#riwayat-modal').removeClass('hidden');


});

// Close history modal
$('#tutup-riwayat').click(function() {
$('#riwayat-modal').addClass('hidden');
});

// Cetak laporan button
$('#cetak-laporan').click(function() {
window.print();
});


const now = new Date();
const today = now.getFullYear() + '-' +
String(now.getMonth() + 1).padStart(2, '0') + '-' +String(now.getDate()).padStart(2, '0');
$('#tanggal-mulai, #tanggal-selesai').val(today);
});

loadCategories("Semua Kategori","#kategori-laporan","");

$("#periode").change(function() {
  const val = $(this).val();
  if (val === "kustom") {
    $("#tanggal-mulai-container, #tanggal-selesai-container").removeClass("hidden");
  } else {
    $("#tanggal-mulai-container, #tanggal-selesai-container").addClass("hidden");
  }
});

$('#tanggal-mulai, #tanggal-selesai').change(function() {
  const start = $('#tanggal-mulai').val();
  const end = $('#tanggal-selesai').val();

  if (start && end) {
    filterRowsByRange(start, end);
  }
});
function formatDate(date) {
  let dd = date.getDate();
  let mm = date.getMonth() + 1;
  let yyyy = date.getFullYear();

  if (dd < 10) dd = '0' + dd;
  if (mm < 10) mm = '0' + mm;

  return `${yyyy}-${mm}-${dd}`;
}

function parseDate(str) {
  const parts = str.split('-');
  return new Date(parts[0], parts[1] - 1, parts[2]);
}

function filterRowsByDate(dateStr) {
  $("#bodyReportStock").find("tr[data-filter]").each(function() {
const rowDate = $(this).attr("data-filter").trim();

  console.log("Comparing:", rowDate, "to", dateStr, "=>", rowDate === dateStr);
    $(this).toggle(rowDate === dateStr);
  });
}

function filterRowsByMonth(month, year) {
  $("#bodyReportStock").find("tr[data-filter]").each(function() {
    const rowDate = $(this).attr("data-filter");
    const parts = rowDate.split('-');
    const rowMonth = parseInt(parts[1]);
    const rowYear = parseInt(parts[0]);

    $(this).toggle(rowMonth === month && rowYear === year);
  });
}

function filterRowsByYear(year) {
  $("#bodyReportStock").find("tr[data-filter]").each(function() {
    const rowDate = $(this).attr("data-filter");
    const parts = rowDate.split('-');
    const rowYear = parseInt(parts[0]);
    $(this).toggle(rowYear === year);
  });
}

function filterRowsByWeek(date) {
  const day = date.getDay(); 
  const diffToMonday = day === 0 ? 6 : day - 1; 
  const monday = new Date(date);
  monday.setDate(date.getDate() - diffToMonday);

  const nextMonday = new Date(monday);
  nextMonday.setDate(monday.getDate() + 7);
  $("#bodyReportStock").find("tr[data-filter]").each(function() {
    const rowDate = $(this).attr("data-filter");
    const dt = parseDate(rowDate);

    const isInWeek = dt >= monday && dt < nextMonday;
    $(this).toggle(isInWeek);
  });
}

function filterRowsByRange(startStr, endStr) {
  const start = parseDate(startStr);
  const end = parseDate(endStr);

  $("#bodyReportStock").find("tr[data-filter]").each(function() {
    const rowDate = $(this).attr("data-filter");
    const dt = parseDate(rowDate);

    const isInRange = dt >= start && dt <= end;
    $(this).toggle(isInRange);
  });
}

function formatReadableDate(date) {
  return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
}
function updatePeriodeLabel(periode, start, end) {
  const today = new Date();
  let label = "";

  if (periode === 'hari-ini') {
    label = `Periode: ${formatReadableDate(today)}`;
  } 
  else if (periode === 'minggu-ini') {
    const day = today.getDay();
    const diffToMonday = day === 0 ? 6 : day - 1;
    const monday = new Date(today);
    monday.setDate(today.getDate() - diffToMonday);
    const sunday = new Date(monday);
    sunday.setDate(monday.getDate() + 6);
    label = `Periode: ${formatReadableDate(monday)} - ${formatReadableDate(sunday)}`;
  }
  else if (periode === 'bulan-ini') {
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
    label = `Periode: ${formatReadableDate(firstDay)} - ${formatReadableDate(lastDay)}`;
  }
  else if (periode === 'tahun-ini') {
    const firstDay = new Date(today.getFullYear(), 0, 1);
    const lastDay = new Date(today.getFullYear(), 11, 31);
    label = `Periode: ${formatReadableDate(firstDay)} - ${formatReadableDate(lastDay)}`;
  }
  else if (periode === 'kustom' && start && end) {
    const startDate = parseDate(start);
    const endDate = parseDate(end);
    label = `Periode: ${formatReadableDate(startDate)} - ${formatReadableDate(endDate)}`;
  }

  $('#periodeFilter').text(label);
}
function applyAllFilters() {
  const periode = $('#periode').val();
  const kategori = $('#kategori-laporan').val();
  const status = $('#status-laporan').val();
  const start = $('#tanggal-mulai').val();
  const end = $('#tanggal-selesai').val();

  const today = new Date();

updatePeriodeLabel(periode, start, end);

  let totalStockInitial = 0;
  let totalStockIn = 0;
  let totalStockOut = 0;
  let totalStockEnd = 0;

  $("#bodyReportStock").find("tr[data-filter]").each(function() {
    const $tr = $(this);
    const rowDate = $tr.attr("data-filter");
    const rowKategori = $tr.find("td:nth-child(3)").text().trim();

    const stockInitial = parseInt($tr.find("td:nth-child(5)").text().trim()) || 0;
    const stockIn = parseInt($tr.find("td:nth-child(6)").text().trim()) || 0;
    const stockOut = parseInt($tr.find("td:nth-child(7)").text().trim()) || 0;
    const stockEnd = parseInt($tr.find("td:nth-child(8)").text().trim()) || 0;

    let show = true;

    if (periode === 'hari-ini' && rowDate !== formatDate(today)) show = false;
    else if (periode === 'minggu-ini') {
      const dt = parseDate(rowDate);

      const day = today.getDay();
      const diffToMonday = day === 0 ? 6 : day - 1;
      const monday = new Date(today);
      monday.setDate(today.getDate() - diffToMonday);
      const nextMonday = new Date(monday);
      nextMonday.setDate(monday.getDate() + 7);
      if (dt < monday || dt >= nextMonday) show = false;
    }
    else if (periode === 'bulan-ini') {
      const dt = parseDate(rowDate);
      if (dt.getMonth() + 1 !== (today.getMonth() + 1) || dt.getFullYear() !== today.getFullYear()) show = false;
    }
    else if (periode === 'tahun-ini') {
      const dt = parseDate(rowDate);
      if (dt.getFullYear() !== today.getFullYear()) show = false;
    }
    else if (periode === 'kustom' && start && end) {

      const dt = parseDate(rowDate);
      const dtStart = parseDate(start);
      const dtEnd = parseDate(end);
      if (dt < dtStart || dt > dtEnd) show = false;
    }

    if (kategori && kategori !== "Semua Kategori" && kategori !== rowKategori) {
      show = false;
    }

    if (status) {
      if (status === "tersedia" && stockEnd <= 0) show = false;
      else if (status === "menipis" && (stockEnd <= 0 || stockEnd > 10)) show = false; 
      else if (status === "habis" && stockEnd > 0) show = false;
    }

    $tr.toggle(show);

    if (show) {
      totalStockInitial += stockInitial;
      totalStockIn += stockIn;
      totalStockOut += stockOut;
      totalStockEnd += stockEnd;
    }
  });

  // Update total di row footer
  const $totalRow = $('#bodyReportStock').siblings('tfoot').find('tr.total-row');
  if ($totalRow.length) {
    $totalRow.find('th:nth-child(2)').text(totalStockInitial);
    $totalRow.find('th:nth-child(3)').text(totalStockIn);
    $totalRow.find('th:nth-child(4)').text(totalStockOut);
    $totalRow.find('th:nth-child(5)').text(totalStockEnd);
  }
}

$('#terapkan-filter').click(function() {
  applyAllFilters();
});
$("#terapkan-filter").click();
</script>
</body>
</html>