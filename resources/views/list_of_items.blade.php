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
<!-- Daftar Barang Page -->
<div id="daftar-barang-page" class="min-h-screen flex">

@include('components.sidebar')
<!-- Main Content -->
<div class="flex-1 overflow-auto">
<!-- Header -->
@include('components.header')
<!-- Daftar Barang Content -->
<main class="flex-1 p-6">
<div class="max-w-7xl mx-auto">
<div class="md:flex md:items-center md:justify-between">
<div class="flex-1 min-w-0">
<h1 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
Daftar Barang
</h1>
</div>
<div class="mt-4 flex md:mt-0 md:ml-4">
<button type="button" id="tambah-barang-btn" class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
<i class="fas fa-plus mr-2"></i> Tambah Barang
</button>
</div>
</div>

<!-- Filters and Search -->
<div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg p-4">
<div class="grid grid-cols-1 gap-4 md:grid-cols-3">
<div>
<label for="search" class="block text-sm font-medium text-gray-700">Cari Barang</label>
<div class="mt-1 relative rounded-md shadow-sm">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<i class="fas fa-search text-gray-400"></i>
</div>
<input type="text" name="search" id="search" class="px-3 py-2 border rounded-md text-sm focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500 block w-full pl-10 sm:text-sm border-gray-300 outline-none" placeholder="Nama atau kode barang" required>
</div>
</div>
<div>
<label for="kategori" class="block text-sm font-medium text-gray-700">Kategori</label>
<select id="kategori" name="kategori" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
<option value="">Semua Kategori</option>
</select>
</div>
<div>
<label for="status" class="block text-sm font-medium text-gray-700">Status Stok</label>
<select id="status" name="status" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
<option value="semua status">Semua Status</option>
<option value="tersedia">Tersedia</option>
<option value="habis">Habis</option>
<option value="menipis">Menipis</option>
</select>
</div>
</div>
<div class="mt-4 flex justify-end">
<button id="applyFilter" type="button" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
<i class="fas fa-filter mr-2"></i> Terapkan Filter
</button>
</div>
</div>

<!-- Barang Table -->
<div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
<div class="px-4 py-5 sm:px-6 flex justify-between items-center">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Daftar Semua Barang
</h3>
<span class="text-sm text-gray-500">Total: <span id="count"></span> barang</span>
</div>
<div class="border-t border-gray-200">
<div class="overflow-x-auto">
<table class="min-w-full divide-y divide-gray-200">
<thead class="bg-gray-50">
<tr>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"> Barang</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Awal</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
<th scope="col" class="px-6 py-3 text-left  text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
</tr>
</thead>
<tbody class="bg-white divide-y divide-gray-200">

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

<!-- Modal Tambah/Edit Barang -->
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

      </select>
    </div>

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


    <div>
      <label for="modal-deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
      <textarea id="modal-deskripsi" name="description" rows="4"
        class="mt-1 block w-full border-gray-300 rounded-md outline-none p-2 sm:text-sm border resize-none"
        placeholder="Masukan disini"></textarea>
    </div>

<div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Upload Gambar</label>

      <!-- File input -->
      <input type="file" id="image-upload" name="image" accept="image/*" class="hidden" >

      <!-- Custom button -->
      <label for="image-upload"
        class="inline-flex items-center px-3 py-2 bg-emerald-600 text-white text-sm rounded cursor-pointer hover:bg-emerald-700 transition">
        <i class="fa-solid fa-image mr-2"></i> Pilih Gambar
      </label>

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
  sessionStorage.removeItem('items');
});

const fields = [
  { selector: "#modal-kode", max: 20 },
  { selector: "#modal-nama", max: 100 },
  { selector: "#modal-stok", max: 12 },
  { selector: "#modal-harga", max: 12 },
  { selector: "#modal-deskripsi", max: 1000 }
];

fields.forEach(field => {
  validateLength(field.selector, 0, field.max);
});



$('#tambah-barang-btn').click(function() {
$('#modal-title').text('Tambah Barang Baru');
$('#item-form')[0].reset();
$('#item-id').val('');
$('#item-modal').removeClass('hidden');
  $('#preview-thumbnail').attr("src","").addClass("hidden");
});

$('#save-cancel').click(function() {
$('#item-modal').addClass('hidden');
});

function renderItems(data) {
  let html = '';
const renderData = initPagination({
  data: data,
  itemsPerPage: 15,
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
  <button class="edit-item text-emerald-600" data-id="${item.id}"><i class="fas fa-edit"></i></button>
  <button class="delete-item text-red-600 ml-3" data-id="${item.id}"><i class="fas fa-trash"></i></button>
  </div>
  
</td>
</tr>
    `;
  }
});
  count(data);
messageActTable("#nodata",data,"Tidak ada data");
}

function setItemsToStorage(data) {
  sessionStorage.setItem('items', JSON.stringify(data));
  renderItems(data);
} 

function fetchItemsFromServer() {
  $.get('/items', function (res) {
    setItemsToStorage(res.data);
  });
}

function fetchItems() {
  const cached = sessionStorage.getItem('items');
  if (cached) {
    renderItems(JSON.parse(cached));
  } else {
    fetchItemsFromServer();
  }
}
fetchItems();

function filterItems() {
  const keyword = $('#search').val().toLowerCase();
  const kategori = $('#kategori').val().toLowerCase();
  const status = $('#status').val().toLowerCase();
  if (kategori === "semua kategori" && status === "semua status"){
  $('tbody tr').show();
   $("#pagination-container").removeClass("hidden");
    messageActTable("#nodata",[],"");
  	return;
}
  let foundMatch = false;

  $('tbody tr').each(function () {
    const row = $(this);
    const rowText = row.text().toLowerCase();
    const rowKategori = row.find('[data-category]').text().trim().toLowerCase();
    const rowStock = parseInt(row.find('[data-stock]').text().trim());

    let rowStatus = '';
    if (rowStock === 0) {
      rowStatus = 'habis';
    } else if (rowStock <= 10) {
      rowStatus = 'menipis';
    } else {
      rowStatus = 'tersedia';
    }

    const matchSearch = keyword === '' || rowText.includes(keyword);
    const matchKategori = (kategori === "semua kategori") || rowKategori === kategori;
    const matchStatus = (status === "semua status") || rowStatus === status;

    if (matchSearch && matchKategori && matchStatus) {
      row.show();
      foundMatch = true;
      messageActTable("#nodata",[],"");
      $("#pagination-container").removeClass("hidden");
    } else {
      row.hide();
    }
  });

 if(!foundMatch){
    messageActTable("#nodata",[],"Tidak ada data");
   $("#pagination-container").addClass("hidden");
 }else{
   $("#pagination-container").removeClass("hidden"); 
     messageActTable("#nodata",data,"");
}

}
$('#applyFilter').on('click', function () {
  filterItems();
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
  sessionStorage.removeItem('items'); 
  fetchItemsFromServer();
  if(id){
  showToast('success', 'Barang berhasil diperbaharui');
  }else{
   showToast('success', 'Barang berhasil ditambahkan');
  }
  
},

    error: function (xhr) {
 const errors = xhr.responseJSON.errors;
      if (errors) {
        showToast('error','Terjadi kesalahan. Silakan coba lagi');
  $("#save-item").prop('disabled', false).text('Simpan');
   } else {
        showToast('error', 'Terjadi kesalahan. Silakan coba lagi.');
         $("#save-item").prop('disabled', false).text('Simpan');
   }
    }
        
  });
});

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


  $('#modal-title').text('Edit Barang');
  $('#item-modal').removeClass('hidden');
  $('#item-id').val(id);
  $('#modal-kode').val(code);
  $('#modal-nama').val(name);
  $('#modal-kategori').val(category);
  $('#modal-stok').val(stock);
  $('#modal-harga').val(price);
  $('#modal-deskripsi').val(description);
 
fields.forEach(field => {
validateLength(field.selector, 0, field.max); 
  validateLength(field.selector, $(field.selector).val().length, field.max); 
});


  if (image) {
    $('#preview-thumbnail')
      .attr('src', `/${image}`)
      .removeClass('hidden');
  } else {
    $('#preview-thumbnail').addClass('hidden');
  }
});


$(document).on('click', '.delete-item', function () {

  const id = $(this).data('id');
  showConfirm('Yakin ingin menghapus barang ini?', {
    confirmText: 'Hapus',
    cancelText: 'Batal'
  }).then(()=>{
    $.ajax({
      url: `/items/${id}`,
      type: 'POST',
      data: {
        _token: $('input[name="_token"]').val(),
        _method: 'DELETE',
      },
success: function (res) {
  sessionStorage.removeItem('items');
  fetchItemsFromServer();

  showToast('success', 'Berhasil menghapus data');
}

    });
  }).catch(() => {
  showToast('warning', 'Penghapusan dibatalkan.');
  });
  
});

let countT;
$('#search').on('keyup', function () {
  const val = $(this).val();
  const valLower = val.toLowerCase();
  const isSrch = [];
  
  $('tbody tr').each(function (idx,item) {
    const code = $(this).find('[data-code]').text();
    const name = $(this).find('[data-name]').text().toLowerCase();

    const suitable = code.includes(val) || name.includes(valLower);

    $(this).toggle(suitable); 
    isSrch.push(suitable); 
    countT = idx;
  });

  const allFalse = isSrch.every(val => val === false);
  if (allFalse) {
    messageActTable("#nodata", [], "Tidak ada data");
    $("#pagination-container").addClass("hidden");
    count([]);
  } else {
      $("#pagination-container").removeClass("hidden");
    $("#nodata").text("");
const data = Array.from({ length: countT + 1 }, (_, i) => i);
   count(data);
  }
});


loadCategories("Pilih Kategori","#modal-kategori");
loadCategories("Semua Kategori","#kategori","");
  previewImg('#image-upload', '#image-preview', '#preview-thumbnail');

</script>

</body>
</html>