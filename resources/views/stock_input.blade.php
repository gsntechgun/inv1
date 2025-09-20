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
<body class="bg-gray-50 ">
    <!-- Input Stok Page -->
  <div id="input-stok-page" class="min-h-screen flex">
@include('components.sidebar')
 <!-- Main Content -->
  <div class="flex-1 overflow-auto">
 <!-- Header -->
@include('components.header')
            <!-- Input Stok Content -->
  <main class="flex-1 p-6">

<div class="max-w-7xl mx-auto">
<div class="md:flex md:items-center md:justify-between ">
<div class="flex-1 min-w-0">
<h1 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
Input Stok Masuk/Keluar
</h1>
</div>
<div class="mt-4 flex md:mt-0 md:ml-4">
<button type="button" class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
<i class="fas fa-history mr-2"></i> Riwayat Transaksi
</button>
</div>
</div>

<div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-2">
<!-- Form Input Stok -->
<div class="bg-white shadow overflow-hidden sm:rounded-lg">
<div class="px-4 py-5 sm:px-6">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Form Input Stok
</h3>
<p class="mt-1 max-w-2xl text-sm text-gray-500">
  Masukkan data stok masuk atau keluar.  
  <span class="text-red-500">Isi dengan teliti.</span>
</p>

</div>
<div class="border-t border-gray-200">
<form>
	 <input type="hidden" name="_token" value="{{ csrf_token() }}">
<div class="px-4 py-5 sm:p-6">
<div class="grid grid-cols-1 gap-5">
<div>
  <label for="jenis-transaksi" class="block text-sm font-medium text-gray-700">Jenis Transaksi</label>
  <select id="jenis-transaksi" name="type" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
      <option value="masuk">Stok Masuk</option>
      <option value="keluar">Stok Keluar</option>
  </select>
</div>

<div>
  <label for="barang" class="block text-sm font-medium text-gray-700">Pilih Barang</label>
  <select id="barang" name="item" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
   
   <option selected disabled>Pilih Barang</option>
      
  </select>
</div>

<div>
  <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah</label>
  <input type="number" name="quantity" id="jumlah" class="mt-1 px-3 py-2 border rounded-md text-sm focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md outline-none" placeholder="Masukan disini">
</div>

<div>
  <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal Transaksi</label>
  <input type="date" name="date" id="tanggal" class="mt-1 px-3 py-2 border rounded-md text-sm focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500 block w-full shadow-sm sm:text-sm border-gray-300">
</div>

<div>
  <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
  <textarea id="keterangan" name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md outline-none p-2 sm:text-sm border resize-none" placeholder="Tambahkan keterangan transaksi..."></textarea>
</div>
</div>
</div>
<div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
<button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
Simpan Transaksi
</button>
</div>
</form>
</div>
</div>

<!-- Informasi Barang -->
<div class="bg-white shadow overflow-hidden sm:rounded-lg">
<div class="px-4 py-5 sm:px-6">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Informasi Barang
</h3>
<p class="mt-1 max-w-2xl text-sm text-gray-500">
Detail barang yang dipilih
</p>
</div>
<div class="border-t border-gray-200">
<div class="px-4 py-5 sm:p-6">
<div class="flex flex-col items-center justify-center text-center py-8">
<i class="fas fa-box-open text-4xl text-gray-300 mb-4"></i>
<h4 class="text-sm font-medium text-gray-500">Pilih barang untuk melihat detail</h4>
<p class="mt-1 text-xs text-gray-400">Pilih barang dari dropdown form untuk melihat informasi stok saat ini</p>
</div>
<div class="hidden" id="barang-info">
<div class="flex items-center">
<div class="flex-shrink-0 h-16 w-16 bg-emerald-100 rounded-md flex items-center justify-center">
  <i class="fas fa-box text-emerald-600 text-xl"></i>
</div>
<div class="ml-4">
  <h4 class="text-lg font-medium text-gray-900" id="info-nama">Nama Barang</h4>
  <p class="text-sm text-gray-500" id="info-kode">Kode: -</p>
</div>
</div>
<dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
<div class="px-4 py-5 bg-gray-50 shadow rounded-lg overflow-hidden">
  <dt class="text-sm font-medium text-gray-500 truncate">Stok Saat Ini</dt>
  <dd class="mt-1 text-2xl font-semibold text-gray-900" id="info-stok">0</dd>
</div>
<div class="px-4 py-5 bg-gray-50 shadow rounded-lg overflow-hidden">
  <dt class="text-sm font-medium text-gray-500 truncate">Harga Satuan</dt>
  <dd class="mt-1 text-2xl font-semibold text-gray-900" id="info-harga">Rp 0</dd>
</div>
</dl>
<div class="mt-5 bg-emerald-50 p-4 rounded-md">
<div class="flex">
  <div class="flex-shrink-0">
      <i class="fas fa-info-circle text-emerald-400"></i>
  </div>
  <div class="ml-3">
      <h3 class="text-sm font-medium text-emerald-800">Informasi Stok</h3>
      <div class="mt-2 text-sm text-emerald-700">
          <p id="info-pesan">Pilih barang untuk melihat informasi stok</p>
      </div>
  </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

<!-- Riwayat Transaksi Terbaru -->
<div class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
<div class="px-4 py-5 sm:px-6">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Riwayat Transaksi Terbaru
</h3>
<p class="mt-1 max-w-2xl text-sm text-gray-500">
<span id="count"></span> transaksi terakhir yang dicatat
</p>
</div>
<div class="border-t border-gray-200">
<div class="overflow-x-auto">
<table class="min-w-full divide-y divide-gray-200">
<thead class="bg-gray-50">
<tr>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barang</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
</tr>
</thead>
<tbody class="bg-white divide-y divide-gray-200">
	

</tbody>
</table>
</div>
<p id="nodata"></p>
</div>
</div>

<div class="my-4 flex justify-center" id="pagination-container"></div>

</div>

  </main>
  </div>
        
        
    </div>

<script>

$(document).ready(function() {

validateLength("#jumlah", 1, 12);
validateLength("#keterangan", 1, 30);
const now = new Date();
const today = now.getFullYear() + '-' +
  String(now.getMonth() + 1).padStart(2, '0') + '-' +String(now.getDate()).padStart(2, '0');
$('#tanggal').val(today);
let dataId = null;
let lastSelectedIndex = null;

$('#barang').change(function() {
const selectedOption = $(this).find('option:selected');
lastSelectedIndex = this.selectedIndex;
if (selectedOption.val()) {
$('.flex.flex-col.items-center').addClass('hidden');
$('#barang-info').removeClass('hidden');

const id = selectedOption.val();
dataId = selectedOption.attr("data-id");
const name = selectedOption.attr("data-name");
const code = selectedOption.attr("data-code");
const stock = selectedOption.attr("data-stock");
const price = selectedOption.attr("data-price");

$('#info-nama').text(name);
$('#info-kode').text('Kode: ' + code);
$('#info-stok').text(stock);
$('#info-harga').text(toIDR(Number(price)));

const transactionType = $('#jenis-transaksi').val();
if (transactionType === 'masuk') {
$('#info-pesan').text('Stok akan bertambah setelah transaksi disimpan.');
} else {
if (data.stok <= 5) {
$('#info-pesan').html('Stok hampir habis! <span class="font-bold">Pastikan stok cukup sebelum melakukan pengurangan.</span>');
} else {
$('#info-pesan').text('Stok akan berkurang setelah transaksi disimpan.');
}
}
} else {
$('#barang-info').addClass('hidden');
$('.flex.flex-col.items-center').removeClass('hidden');
}
});

// Handle transaction type change
$('#jenis-transaksi').change(function() {
if ($('#barang').val()) {
$('#barang').trigger('change');
}
});


$('form').on('submit', function(e) {
e.preventDefault();
//validation
const barang = $('#barang').val();
const jumlah = $('#jumlah').val();
const tanggal = $('#tanggal').val();
const keterangan = $('#keterangan').val();

if (!barang || !jumlah || !tanggal || !keterangan) {
showToast("warning",'Harap isi semua field yang wajib diisi!');
return;
}
const form = $('form')[0];
const formData = new FormData(form);
formData.append('item_id', dataId);
 $(this).find("button[type=submit]").prop('disabled', true).text('Memproses...');
  $.ajax({
    url: '/history-stock',
    type: 'POST',
    headers: {
      'X-CSRF-TOKEN': $('input[name="_token"]').val()
    },
    data: formData,
    contentType: false,
    processData: false,
success: function (res) {

$("form").find("button[type=submit]").prop('disabled', false).text('Simpan');
  showToast('success', "Data berhasil di simpan");
    sessionStorage.removeItem('items'); 
  fetchItemsFromServer();
 $('#jumlah').val('');
$('#keterangan').val('');
 const addStock = Number($("#jumlah").val());
const nowStock = Number($('#info-stok').text());
const typeTrx = $("#jenis-transaksi").val();

(typeTrx === "masuk" 
  ? $('#info-stok').text(nowStock + addStock) 
  : $('#info-stok').text(nowStock- addStock)
);

(async () => {
    loadItems("Pilih Barang", "#barang", "selected disabled");
    await new Promise(resolve => setTimeout(resolve, 1000));

    const select = document.getElementById('barang');
    if (typeof lastSelectedIndex !== 'undefined') {
        select.selectedIndex = lastSelectedIndex;
        select.dispatchEvent(new Event('change'));
    } else {
alert('lastSelectedIndex belum didefinisikan');
    }
})();



},
    error: function (xhr) {
 const errors = xhr.responseJSON.errors;
    if (errors) {
  showToast('error', Object.values(errors).join('<br>'));
   }else if(xhr.code = "QUANTITY_EXCEEDS_LIMIT"){
alert(JSON.stringify(xhr))
  showToast("danger","Jumlah Stok keluar melebihi stok yang ada. Mohon input ulang.");
$("form").find("button[type=submit]").prop('disabled', false).text('Simpan');

 }else {
   showToast('error', 'Terjadi kesalahan. Silakan coba lagi.');
   }
   
    }
  
  });
});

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
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${dateFormat(item.date)}</td>
<td class="px-6 py-4 whitespace-nowrap">
  <div class="text-sm font-medium text-gray-900">${item.item.replace(/-.*/, '').trim()}</div>
  <div class="text-sm text-gray-500">${item.item.replace(/^.*?-\s*/, '')}</div>
</td>
<td class="px-6 py-4 whitespace-nowrap">
  <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${
    item.type === "keluar" 
      ? "bg-red-100 text-red-800" 
      : "bg-emerald-100 text-emerald-800"
  }">${capitalizeFirstLetter(item.type)}</span>
</td>

<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.quantity} unit</td>
<td class="px-6 py-4 text-sm text-gray-500">${item.description}</td>
</tr>
    `;
  }
});

if(data.length === 0){
$("table").addClass("hidden")
messageActTable("#nodata",[],"Tidak ada data");	
}
  count(data);
}
function setItemsToStorage(data) {
  sessionStorage.setItem('history', JSON.stringify(data));
  renderItems(data);
}
function fetchItemsFromServer() {
  $.get('/history-stock', function (res) {
   setItemsToStorage(res.data);
  });
}

function fetchItems() {
  const cached = sessionStorage.getItem('history');
  if (cached) {
    renderItems(JSON.parse(cached));
  } else {
    fetchItemsFromServer();
  }
}
fetchItems();

</script>


<script>
loadItems("Pilih Barang","#barang","selected disabled");
</script>

</body>
</html>