<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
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

</style>
</head>
<body class="bg-gray-50">
<div id="pencarian-page" class="min-h-screen flex">
@include('components.sidebar')
<!-- Main Content -->
<div class="flex-1 overflow-auto">
<!-- Header -->
@include('components.header')
<main class="flex-1 p-6">
<div class="max-w-7xl mx-auto">
<div class="md:flex md:items-center md:justify-between">
<div class="flex-1 min-w-0">
<h1 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
Pencarian & Filter Barang
</h1>
</div>
<div class="mt-4 flex md:mt-0 md:ml-4">
<button type="button" id="reset-filter" class="ml-3 inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
<i class="fas fa-redo mr-2"></i> Reset Filter
</button>
</div>
</div>

<!-- Filters Section -->
<div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
<div class="px-4 py-5 sm:p-6">
<h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
Filter Pencarian
</h3>
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
<div>
<label for="search-keyword" class="block text-sm font-medium text-gray-700">Kata Kunci</label>
<div class="mt-1 relative rounded-md shadow-sm">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<i class="fas fa-search text-gray-400"></i>
</div>
<input type="text" name="search-keyword" id="search-keyword" class="px-3 py-2 border rounded-md text-sm focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500 block w-full pl-10 sm:text-sm border-gray-300 outline-none" placeholder="Nama atau kode barang">
</div>
</div>

<div>
<label for="filter-kategori" class="block text-sm font-medium text-gray-700">Kategori</label>
<select id="filter-kategori" name="filter-kategori" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
<option value="">Semua Kategori</option>

</select>
</div>

<div>
<label for="filter-status" class="block text-sm font-medium text-gray-700">Status Stok</label>
<select id="filter-status" name="filter-status" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
<option value="">Semua Status</option>
<option value="tersedia">Tersedia</option>
<option value="menipis">Menipis (≤ 5)</option>
<option value="habis">Habis</option>
</select>
</div>

<div>
<label for="filter-harga" class="block text-sm font-medium text-gray-700">Rentang Harga</label>
<select id="filter-harga" name="filter-harga" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
<option value="">Semua Harga</option>
<option value="0-500000">≤ Rp 500.000</option>
<option value="500000-2000000">Rp 500.000 - 2 Juta</option>
<option value="2000000-5000000">Rp 2 - 5 Juta</option>
<option value="5000000-10000000">Rp 5 - 10 Juta</option>
<option value="10000000+">≥ Rp 10 Juta</option>
</select>
</div>
</div>

<div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
<div>
<label for="filter-stok-min" class="block text-sm font-medium text-gray-700">Stok Minimum</label>
<input type="number" id="filter-stok-min" name="filter-stok-min" class="mt-1 px-3 py-2 border rounded-md text-sm focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500 block w-full sm:text-sm border-gray-300 outline-none" placeholder="0">
</div>

<div>
<label for="filter-stok-max" class="block text-sm font-medium text-gray-700">Stok Maksimum</label>
<input type="number" id="filter-stok-max" name="filter-stok-max" class="mt-1 px-3 py-2 border rounded-md text-sm focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500 block w-full  sm:text-sm border-gray-300 outline-none" placeholder="100">
</div>

<div>
<label for="filter-sort" class="block text-sm font-medium text-gray-700">Urutkan Berdasarkan</label>
<select id="filter-sort" name="filter-sort" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
<option value="nama-asc">Nama (A-Z)</option>
<option value="nama-desc">Nama (Z-A)</option>
<option value="stok-asc">Stok (Terendah)</option>
<option value="stok-desc">Stok (Tertinggi)</option>
<option value="harga-asc">Harga (Terendah)</option>
<option value="harga-desc">Harga (Tertinggi)</option>
<option value="terbaru">Terbaru</option>
<option value="terlama">Terlama</option>
</select>
</div>

<div class="flex items-end">
<button type="button" id="terapkan-pencarian" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
<i class="fas fa-filter mr-2"></i> Terapkan Filter
</button>
</div>
</div>
</div>
</div>

<!-- Results Section -->
<div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
<div class="px-4 py-4 sm:px-6 flex justify-between items-center">
<div>
<h3 class="text-lg leading-6 font-medium text-gray-900">
Hasil Pencarian
</h3>
<p class="mt-1 text-sm text-gray-500" id="results-count">
Menampilkan 0 dari 0 barang
</p>
</div>
</div>
<div class="border-t border-gray-200">
<div class="overflow-x-auto">
<table class="min-w-full divide-y divide-gray-200">
<thead class="bg-gray-50">
<tr>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barang</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
</tr>
</thead>
<tbody class="bg-white divide-y divide-gray-200" id="search-results">

</tbody>
</table>
<p id="nodata"></p>
</div>
</div>

<div class="my-4 flex justify-center" id="pagination-container"></div>

</div>

</div>
</main>
</div>
</div>

<!-- Modal Detail Barang -->
<div class="fixed z-10 inset-0 overflow-y-auto hidden" id="detail-modal">
<div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
<div class="fixed inset-0 transition-opacity" aria-hidden="true">
<div class="absolute inset-0 bg-gray-500 opacity-75"></div>
</div>
<span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
<div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
<div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
<div class="sm:flex sm:items-start">
<div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-emerald-100 sm:mx-0 sm:h-10 sm:w-10">
<i class="fas fa-box text-emerald-600"></i>
</div>
<div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
<h3 class="text-lg leading-6 font-medium text-gray-900" id="detail-title">
Detail Barang
</h3>
<div class="mt-4">
<div class="border-t border-gray-200 pt-4">
<dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
<div class="sm:col-span-1">
<dt class="text-sm font-medium text-gray-500">Kode Barang</dt>
<dd class="mt-1 text-sm text-gray-900" id="detail-kode">-</dd>
</div>
<div class="sm:col-span-1">
<dt class="text-sm font-medium text-gray-500">Nama Barang</dt>
<dd class="mt-1 text-sm text-gray-900" id="detail-nama">-</dd>
</div>
<div class="sm:col-span-1">
<dt class="text-sm font-medium text-gray-500">Kategori</dt>
<dd class="mt-1 text-sm text-gray-900" id="detail-kategori">-</dd>
</div>
<div class="sm:col-span-1">
<dt class="text-sm font-medium text-gray-500">Stok Tersedia</dt>
<dd class="mt-1 text-sm text-gray-900" id="detail-stok">-</dd>
</div>
<div class="sm:col-span-1">
<dt class="text-sm font-medium text-gray-500">Harga Satuan</dt>
<dd class="mt-1 text-sm text-gray-900" id="detail-harga">-</dd>
</div>
<div class="sm:col-span-1">
<dt class="text-sm font-medium text-gray-500">Status</dt>
<dd class="mt-1 text-sm text-gray-900" id="detail-status">-</dd>
</div>
<div class="sm:col-span-2">
<dt class="text-sm font-medium text-gray-500">Deskripsi</dt>
<dd class="mt-1 text-sm text-gray-900" id="detail-deskripsi">-</dd>
</div>
<div class="sm:col-span-2">
<dt class="text-sm font-medium text-gray-500">Tanggal Ditambahkan</dt>
<dd class="mt-1 text-sm text-gray-900" id="detail-tanggal">-</dd>
</div>
</dl>
</div>
</div>
</div>
</div>
</div>
<div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
<button type="button" id="tutup-detail" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
Tutup
</button>
</div>
</div>
</div>
</div>

<!-- Edit-->
<div class="fixed z-10 inset-0 overflow-y-auto hidden" id="item-modal">
<div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
<div class="fixed inset-0 transition-opacity" aria-hidden="true">
<div class="absolute inset-0 bg-gray-500 opacity-75"></div>
</div>
<span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
<div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
<div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
<div class="sm:flex sm:items-start">
<div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-emerald-100 sm:mx-0 sm:h-10 sm:w-10">
<i class="fas fa-box text-emerald-600"></i>
</div>
<div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
<h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
Tambah Barang Baru
</h3>
<div class="mt-2">
<form id="item-form" enctype="multipart/form-data">
  <!-- CSRF Token -->
  <input type="hidden" name="_token" value="{{ csrf_token() }}">

  <input type="hidden" id="item-id" name="id">

  <div class="grid grid-cols-1 gap-4 mt-4">

    <!-- Kode Barang -->
    <div>
      <label for="modal-kode" class="block text-sm font-medium text-gray-700">Kode Barang</label>
      <input type="text" name="code" id="modal-kode"
        class="mt-1 block w-full border-gray-300 rounded-md outline-none p-2 sm:text-sm border"
        placeholder="Masukan disini" required>
    </div>

    <!-- Nama Barang -->
    <div>
      <label for="modal-nama" class="block text-sm font-medium text-gray-700">Nama Barang</label>
      <input type="text" name="name" id="modal-nama"
        class="mt-1 block w-full border-gray-300 rounded-md outline-none p-2 sm:text-sm border"
        placeholder="Masukan disini" required>
    </div>

    <!-- Kategori -->
    <div>
      <label for="modal-kategori" class="block text-sm font-medium text-gray-700">Kategori</label>
      <select id="modal-kategori" name="category"
        class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm"
        required>
        <option selected disabled value="">Pilih Kategori</option>
        <!-- Tambahkan opsi sesuai kebutuhan -->

       
      </select>
    </div>

    <!-- Stok dan Harga -->
    <div class="grid grid-cols-2 gap-4">
      <div>
        <label for="modal-stok" class="block text-sm font-medium text-gray-700">Stok Awal</label>
        <input type="number" name="stock" id="modal-stok"
          class="mt-1 block w-full border-gray-300 rounded-md outline-none p-2 sm:text-sm border"
          placeholder="Masukan disini" required>
      </div>

      <div>
        <label for="modal-harga" class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
        <input type="number" name="price" id="modal-harga"
          class="mt-1 block w-full border-gray-300 rounded-md outline-none p-2 sm:text-sm border"
          placeholder="Masukan disini" required>
      </div>
    </div>

    <!-- Deskripsi -->
    <div>
      <label for="modal-deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
      <textarea id="modal-deskripsi" name="description" rows="4"
        class="mt-1 block w-full border-gray-300 rounded-md outline-none p-2 sm:text-sm border resize-none"
        placeholder="Masukan disini"></textarea>
    </div>

    <!-- Upload Gambar -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Upload Gambar</label>

      <!-- File input -->
      <input type="file" id="image-upload" name="image" accept="image/*" class="hidden" >

      <!-- Custom button -->
      <label for="image-upload"
        class="inline-flex items-center px-3 py-2 bg-emerald-600 text-white text-sm rounded cursor-pointer hover:bg-emerald-700 transition">
        <i class="fa-solid fa-image mr-2"></i> Pilih Gambar
      </label>

      <!-- Preview -->
      <div id="image-preview" class="mt-2 flex justify-center md:block">
        <img id="preview-thumbnail" src="#" alt="Preview"
          class="hidden w-20 h-20 object-cover rounded border border-gray-300" />
      </div>

      <!-- Error Message -->
      <p id="upload-error" class="text-sm text-red-500 mt-1 hidden"></p>
    </div>

  </div>
</form>


</div>
</div>
</div>
</div>
<div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
<button type="button" id="save-item" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-emerald-600 text-base font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:ml-3 sm:w-auto sm:text-sm">
Simpan
</button>
<button type="button" id="save-cancel" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
Batal
</button>
</div>
</div>
</div>
</div>

<script>
window.addEventListener('beforeunload', function () {
  sessionStorage.removeItem('items_s');
});

loadCategories("Pilih Kategori","#modal-kategori");
loadCategories("Semua Kategori","#filter-kategori","");

$('#save-cancel').click(function() {
$('#item-modal').addClass('hidden');
});

function renderItems(data) {
  let html = '';
const renderData = initPagination({
  data: data,
  itemsPerPage: 25,
  tableSelector: 'tbody',
  paginationSelector: '#pagination-container',
  renderRow: function (item, index) {
    return `
<tr>
<td class="px-6 py-4" data-code="${item.code}">${item.code}</td>
<td class="px-6 py-4 grid">
  <div class="text-sm font-medium text-gray-900" data-name="${item.name}">${item.name}</div>
  <div class="text-xs text-gray-500" data-desc="${item.description ?? ''}">${item.description ?? ''}</div>
</td>
<td class="px-6 py-4" data-category="${item.category}">${item.category}</td>

<td class="px-6 py-4" data-img="storage/${item.image_path}">
  <img src="storage/${item.image_path}" alt="${item.name}" class="h-16 w-16 rounded-md" />
</td>

<td class="px-6 py-4" data-stock="${item.stock}">${item.stock}</td>
<td class="px-6 py-4" data-price="${item.price}">Rp ${item.price.toLocaleString()}</td>
<td class="px-6 py-4 whitespace-nowrap">
  <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
    ${item.stock === 0 ? 'bg-red-100 text-red-800' : item.stock <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800'}">
    ${item.stock === 0 ? 'Habis' : item.stock <= 5 ? 'Menipis' : 'Tersedia'}
  </span>
</td>
<td>
<div class="flex gap-3 items-center justify-center">
  <button class="text-emerald-600 view-item" data-id="${item.id}" 
    data-code="${item.code}"
    data-name="${item.name}"
    data-category="${item.category}"
    data-stock="${item.stock}"
    data-price="${item.price}"
    data-description="${item.description}"
    data-date="${item.created_at}"
  ><i class="fas fa-eye"></i></button>
  <button class="edit-item text-blue-600 ml-3" data-id="${item.id}"><i class="fas fa-edit"></i></button>
  </div>
  
</td>
</tr>
    `;
  }
});
  count(data);
messageActTable("#nodata",data,"Tidak ada data");
$('#results-count').text('Menampilkan ' + data.length + ` dari ${data.length} barang`);

}
function setItemsToStorage(data) {
  sessionStorage.setItem('items_s', JSON.stringify(data));
  renderItems(data);
} 
function fetchItemsFromServer() {
  $.get('/items', function (res) {
    setItemsToStorage(res.data);
  });
}
function fetchItems() {
  const cached = sessionStorage.getItem('items_s');
  if (cached) {
    renderItems(JSON.parse(cached));
  } else {
    fetchItemsFromServer();
  }
}
fetchItems();

//edit 
$(document).on('click', '.edit-item', function () {
  const row = $(this).closest('tr'); 
  const id = $(this).data('id');
  const code = row.find('[data-code]').data('code');
  const name = row.find('[data-name]').data('name');
  const category = row.find('[data-category]').data('category');
  const stock = row.find('[data-stock]').data('stock');
  const price = row.find('[data-price]').data('price');
  const description = row.find('[data-desc]').data('desc');
  const image = row.find('[data-img]').data('img');
  const status = row.find('[data-status]').data('status');

  // Tampilkan di modal
  $('#modal-title').text('Edit Barang');
  $('#item-modal').removeClass('hidden');

  $('#item-id').val(id);
  $('#modal-kode').val(code);
  $('#modal-nama').val(name);
  $('#modal-kategori').val(category);
  $('#modal-stok').val(stock);
  $('#modal-harga').val(price);
  $('#modal-deskripsi').val(description);
 validateLength("#modal-kode",$("#modal-kode").val().length,20);
validateLength("#modal-nama",$("#modal-nama").val().length,100);
validateLength("#modal-stok",$("#modal-stok").val().length,12);
validateLength("#modal-harga",$("#modal-harga").val().length,12);
validateLength("#modal-deskripsi",$("#modal-deskripsi").val().length,1000);

  if (image) {
    $('#preview-thumbnail')
      .attr('src', `/${image}`)
      .removeClass('hidden');
  } else {
    $('#preview-thumbnail').addClass('hidden');
  }
});
$('#save-item').click(function () {
  const form = $('#item-form')[0];
  const formData = new FormData(form);
  const id = $('#item-id').val();
  const url = id ? `/items/${id}` : '/items';
  const method = 'POST';

  if (id) {
    formData.append('_method', 'PUT');
  }
  
$("#save-item").prop('disabled', true).text('Memproses...');

  $.ajax({
    url: url,
    type: method,
    headers: {
      'X-CSRF-TOKEN': $('input[name="_token"]').val()
    },
    data: formData,
    contentType: false,
    processData: false,
success: function (res) {
  $('#item-modal').addClass('hidden');
 $("#save-item").prop('disabled', false).text('Simpan');
  sessionStorage.removeItem('items_s'); 
  fetchItemsFromServer();
  showToast('success', "Pembaruan data berhasil");
},

    error: function (xhr) {
 const errors = xhr.responseJSON.errors;
      if (errors) {
  showToast('error', "Terjadi kesalahan hubungi developer");
     $("#save-item").prop('disabled', false).text('Simpan');
   } else {
    $("#save-item").prop('disabled', false).text('Simpan');
        showToast('error', 'Terjadi kesalahan. Silakan coba lagi.');
   }
    }
        
  });
});

$(document).on('click', '.view-item', function () {
  const id = $(this).data('id');
  const code = $(this).data('code');
  const name = $(this).data('name');
  const category = $(this).data('category');
  const stock = $(this).data('stock');
  const price = $(this).data('price');
  const status = $(this).data('stock');
  const description= $(this).data('description');
  const date = $(this).data('date');

  $('#detail-kode').text(code);
  $('#detail-nama').text(name);
  $('#detail-kategori').text(category);
  $('#detail-stok').text(`${stock} unit`);
  $('#detail-harga').text(toIDR(price));

  $('#detail-status').html(` <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
      ${stock === 0 ? 'bg-red-100 text-red-800' : stock <= 10 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800'}">
      ${stock === 0 ? 'Habis' : stock <= 10 ? 'Menipis' : 'Tersedia'}
    </span>`);

  $('#detail-deskripsi').text(description);
  $('#detail-tanggal').text(dateFormat(date));
  $('#detail-modal').removeClass('hidden');
});
$('#tutup-detail').click(function() {
$('#detail-modal').addClass('hidden');
});

function applyFilters() {
const keyword = $('#search-keyword').val().toLowerCase().trim();
const kategori = $('#filter-kategori').val();
const status = $('#filter-status').val();
const harga = $('#filter-harga').val();
const stokMinRaw = $('#filter-stok-min').val();
const stokMaxRaw = $('#filter-stok-max').val();

const stokMin = stokMinRaw.trim() === '' ? null : parseInt(stokMinRaw.trim());
const stokMax = stokMaxRaw.trim() === '' ? null : parseInt(stokMaxRaw.trim());

const sort = $('#filter-sort').val();
const items = JSON.parse(sessionStorage.getItem('items_s') || '[]');

const isDefaultFilter =
keyword === '' &&
(kategori === 'Semua Kategori' || kategori === null) &&
(status === '' || status === null) &&
(harga === '' || harga === null) &&
stokMin === null &&
stokMax === null;

console.log('isDefaultFilter:', isDefaultFilter);

let filtered;

if (isDefaultFilter) {
filtered = [...items];
} else {
filtered = items.filter(item => {
const itemStock = parseInt(item.stock);

// Keyword match
if (keyword) {
const nameMatch = item.name.toLowerCase().includes(keyword);
const codeMatch = (item.code || '').toLowerCase().includes(keyword);
if (!nameMatch && !codeMatch) return false;
}

// Kategori match
if (kategori && kategori !== 'Semua Kategori') {
if (item.category !== kategori) return false;
}

// Status stok match
if (status) {
if (status === 'tersedia' && itemStock <= 10) return false;
else if (status === 'menipis' && (itemStock > 10 || itemStock <= 0)) return false;
else if (status === 'habis' && itemStock !== 0) return false;
}

// Harga match
if (harga) {
if (harga.includes('+')) {
const minHarga = parseInt(harga.replace('+',''));
if (item.price < minHarga) return false;
} else {
const [hMin, hMax] = harga.split('-').map(h => parseInt(h));
if (!isNaN(hMin) && item.price < hMin) return false;
if (!isNaN(hMax) && item.price > hMax) return false;
}
}

// Filter stok min
if (stokMin !== null) {
if (isNaN(stokMin) || itemStock < stokMin) return false;
}

// Filter stok max
if (stokMax !== null) {
if (isNaN(stokMax) || itemStock > stokMax) return false;
}

return true;
});
}

// Sorting
const sortOrder = sort && sort !== '' ? sort : 'nama-asc';
filtered.sort((a, b) => {
switch (sortOrder) {
case 'nama-asc': return a.name.localeCompare(b.name);
case 'nama-desc': return b.name.localeCompare(a.name);
case 'stok-asc': return parseInt(a.stock) - parseInt(b.stock);
case 'stok-desc': return parseInt(b.stock) - parseInt(a.stock);
case 'harga-asc': return a.price - b.price;
case 'harga-desc': return b.price - a.price;
case 'terbaru': return new Date(b.created_at) - new Date(a.created_at);
case 'terlama': return new Date(a.created_at) - new Date(b.created_at);
default: return 0;
}
});

renderItems(filtered);
} 
$('#terapkan-pencarian').click(function () {
  applyFilters();
});
$('#reset-filter').click(function() {
$('#search-keyword').val('');
$('#filter-kategori').val('Semua Kategori');
$('#filter-status').val('');
$('#filter-harga').val('');
$('#filter-stok-min').val('');
$('#filter-stok-max').val('');
$('#filter-sort').val('nama-asc');
const items = JSON.parse(sessionStorage.getItem('items_s') || '[]');
renderItems(items);
showToast('success','Filter telah direset');
});

/*$(document).ready(function() {

// Real-time search functionality
$('#search-keyword').on('keyup', function() {
const value = $(this).val().toLowerCase();
$('table tbody tr').filter(function() {
$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
});

});
});
*/

</script>
</body>
</html>