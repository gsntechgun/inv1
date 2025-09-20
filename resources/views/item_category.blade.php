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
Daftar Kategori 
</h1>
</div>
<div class="mt-4 flex md:mt-0 md:ml-4">
<button type="button" id="tambah-kategori-barang-btn" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
<i class="fas fa-plus mr-2"></i> Tambah Kategori Barang
</button>
</div>
</div>

<!-- Category Table -->
<div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg" id="kategoriTable">
<div class="px-4 py-5 sm:px-6 flex justify-between items-center gap-3">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Daftar  Kategori 
</h3>
<div class="">
  <input type="text" id="search-kategori" placeholder="Cari kategori..." class="w-full sm:w-64 px-3 py-2 border rounded-md text-sm focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500">
</div>
<span class="text-sm text-gray-500">Total: <span id="count"></span> kategori</span>
</div>

<div class="border-t border-gray-200">
<div class="overflow-x-auto">
<table class="min-w-full divide-y divide-gray-200">
<thead class="bg-gray-50">
<tr>

<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>

<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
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
<div class="fixed z-10 inset-0 overflow-y-auto hidden items-center justify-center" id="barang-modal">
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
Tambah Kategori Barang 
</h3>
<div class="mt-2">
	
<form id="barang-form">
	<input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_token">

<input type="hidden" id="kategori-id">
<div class="grid grid-cols-1 gap-4 mt-4">
<div>
<label for="name-kategori" class="block text-sm font-medium text-gray-700">Nama Kategori</label>
<input type="text" name="name-kategori" id="name-kategori" class="mt-1 focus:ring-emerald-500 focus:border-emerald-500 block w-full  sm:text-sm border-gray-300 rounded-md outline-none p-2 rounded-lg border border-gray-200" placeholder="Masukan disini" required>
</div>
</div>
</form>


</div>
</div>
</div>
</div>
<div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
<button type="button" id="simpan-barang" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-emerald-600 text-base font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:ml-3 sm:w-auto sm:text-sm">
Simpan
</button>
<button type="button" id="batal-barang" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
Batal
</button>
</div>
</div>
</div>
</div>

<script>
//$(document).ready(function () { 
validateLength("#name-kategori",0,50);
  const csrfToken = $('#csrf_token').val();
 function renderKategori(data) {
const kategoriPagination = initPagination({
  data: data,
  itemsPerPage: 15,
  tableSelector: '#kategoriTable tbody',
  paginationSelector: '#pagination-container',
  renderRow: function (item, index) {
    return `
      <tr>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${index + 1}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.name}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
          <button class="text-emerald-600 hover:text-emerald-900 mr-3 edit-barang" data-id="${item.id}"><i class="fas fa-edit"></i></button>
          <button class="text-red-600 hover:text-red-900 hapus-barang" data-id="${item.id}"><i class="fas fa-trash"></i></button>
        </td>
      </tr>
    `;
  }
});
count(data);
 messageActTable("#nodata",data,"Tidak ada data");
 }

  function fetchKategoriFromServer() {
    $.get('/categories', function (data) {
     sessionStorage.setItem('kategoriData', JSON.stringify(data));
      kategoriDataGlobal = data;
      applyFilterAndRender();
    });
  }

  // Filter berdasarkan input pencarian
  function applyFilterAndRender() {
    const keyword = $('#search-kategori').val().toLowerCase();
    const filtered = kategoriDataGlobal.filter(item => item.name.toLowerCase().includes(keyword));
    renderKategori(filtered);
  }
  $('#search-kategori').on('input', function () {
    currentPage = 1;
    applyFilterAndRender();
  });

  const data = sessionStorage.getItem('kategoriData');
  if (data) {
    kategoriDataGlobal = JSON.parse(data);
    applyFilterAndRender();
  } else {
    fetchKategoriFromServer();
  }

  // Tambah Kategori
  $('#tambah-kategori-barang-btn').click(function () {
    $('#modal-title').text('Tambah Kategori Barang');
    $('#barang-form')[0].reset();
    $('#kategori-id').val('');
    $('#barang-modal').removeClass('hidden');
focusInput("#name-kategori");
  });

  // Batal
  $('#batal-barang').click(function () {
    $('#barang-modal').addClass('hidden');
  });

  // Simpan (Tambah/Update)
  $('#simpan-barang').click(function () {
    const id = $('#kategori-id').val();
    const name = $('#name-kategori').val().trim();

    if (name.length < 1 || name.length > 50) {
      showToast('warning','Nama kategori harus 1-50 karakter.');
      return;
    }

    const method = id ? 'PUT' : 'POST';
    const url = id ? `/categories/${id}` : '/categories';
    $("#simpan-barang").prop('disabled', true).text('Memproses...');
    
    $.ajax({
      url: url,
      type: method,
      data: {
        name: name,
        _token: csrfToken
      },
      success: function (res) {
        showToast('success', res.message);
   $("#simpan-barang").prop('disabled', false).text('Simpan');
     $('#barang-modal').addClass('hidden');
        fetchKategoriFromServer();
      },
      error: function (xhr) {
        if (xhr.status === 422) {
          const err = xhr.responseJSON.errors;
    swhowToast('danger','Terjadi kesalahan silahkan coba lagi.');
       $("#simpan-barang").prop('disabled', false).text('Simpan');
        } else {
          swhowToast('danger','Terjadi kesalahan.');
             $("#simpan-barang").prop('disabled', false).text('Simpan');
        }
      }
    });
  });

  
  $(document).on('click', '.edit-barang', function () {
    const id = $(this).data('id');
    const selected = kategoriDataGlobal.find(item => item.id == id);

    if (!selected) {
      showToast('warning','Data kategori tidak ditemukan.');
      return;
    }

    $('#modal-title').text('Edit Kategori');
    $('#kategori-id').val(selected.id);
    $('#name-kategori').val(selected.name);
    $('#barang-modal').removeClass('hidden');
    focusInput("#name-kategori");

  });

  // Hapus kategori
$(document).on('click', '.hapus-barang', function () {
  const id = $(this).data('id');

  showConfirm('Yakin ingin menghapus kategori ini?', {
    confirmText: 'Hapus',
    cancelText: 'Batal'
  })
  .then(() => {
    $.ajax({
      url: `/categories/${id}`,
      type: 'DELETE',
      data: { _token: csrfToken },
      success: function (res) {
        showToast('success', 'Kategori berhasil dihapus');
        fetchKategoriFromServer();
      },
      error: function () {
        showToast('danger', 'Gagal menghapus kategori.');
      }
    });
  })
  .catch(() => {
  showToast('warning', 'Penghapusan dibatalkan.');
  });
});

  
//});

</script>

</body>
</html>