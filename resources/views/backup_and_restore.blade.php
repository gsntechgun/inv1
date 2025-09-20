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

.progress-bar {
transition: width 0.5s ease-in-out;
}
</style>
</head>
<body class="bg-gray-50">
<!-- Backup & Restore Page -->
<div id="backup-page" class="min-h-screen flex">
@include('components.sidebar')
<!-- Main Content -->
<div class="flex-1 overflow-auto">
<!-- Header -->
@include('components.header')

<!-- Backup & Restore Content -->
<main class="flex-1 p-6">
<div class="max-w-7xl mx-auto">
<div class="md:flex md:items-center md:justify-between">
<div class="flex-1 min-w-0">
<h1 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
Backup & Restore Data
</h1>
</div>
</div>

<!-- Cards Section -->
<div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
<div class="bg-white overflow-hidden shadow rounded-lg">
<div class="px-4 py-5 sm:p-6">
<div class="flex items-center">
<div class="flex-shrink-0 bg-emerald-100 rounded-md p-3">
<i class="fas fa-download text-emerald-600 text-xl"></i>
</div>
<div class="ml-5 w-0 flex-1">
<dl>
<dt class="text-sm font-medium text-gray-500 truncate">Backup Data</dt>
<dd class="text-sm text-gray-500">Simpan salinan data inventori Anda</dd>
</dl>
</div>
</div>
<div class="mt-6">
<!-- Contoh last backup -->
<p class="text-sm text-gray-500">
Backup data terakhir: <span id="last-backup">{{ $lastBackup ? $lastBackup->created_at->format('d F Y H:i') : '-' }}</span>
</p>

<div class="mt-4">
<button type="button" id="backup-btn" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
<i class="fas fa-download mr-2"></i> Backup Sekarang
</button>
</div>

</div>
</div>
</div>

<!-- Restore Card -->
<div class="bg-white overflow-hidden shadow rounded-lg">
<div class="px-4 py-5 sm:p-6">
<div class="flex items-center">
<div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
<i class="fas fa-upload text-blue-600 text-xl"></i>
</div>
<div class="ml-5 w-0 flex-1">
<dl>
<dt class="text-sm font-medium text-gray-500 truncate">Restore Data</dt>
<dd class="text-sm text-gray-500">Pulihkan data dari file backup</dd>
</dl>
</div>
</div>
<div class="mt-6">
	
<div class="flex items-center justify-center w-full">
  <label for="restore-file" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
    <div class="flex flex-col items-center justify-center pt-5 pb-6">
      <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2"></i>
      <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk upload</span> atau drag and drop</p>
      <p class="text-xs text-gray-500">ZIP (MAX. 2GB)</p>
    </div>
    <input id="restore-file" type="file" class="hidden" accept=".zip" />
  </label>
</div>

<!-- Preview nama file -->
<p id="file-preview" class="mt-2 text-sm text-gray-700 text-center"></p>
<!-- Pesan error jika lebih dari 2GB -->
<p id="file-error" class="mt-1 text-sm text-red-600 text-center hidden"></p>


<div class="mt-4">
<button type="button" id="restore-btn" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
<i class="fas fa-upload mr-2"></i> Restore Data
</button>
</div>
</div>
</div>
</div>
</div>

<!-- Progress Bar Section -->
<div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg hidden" id="progress-section">
<div class="px-4 py-5 sm:p-6">
<h3 class="text-lg leading-6 font-medium text-gray-900 mb-2">
<span id="progress-title">Memproses Data</span>
</h3>
<div class="w-full bg-gray-200 rounded-full h-2.5">
<div id="progress-bar" class="progress-bar bg-emerald-600 h-2.5 rounded-full" style="width: 0%"></div>
</div>
<p class="mt-2 text-sm text-gray-500" id="progress-status">Mempersiapkan...</p>
</div>
</div>

<!-- Riwayat Backup -->
<div class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
<div class="px-4 py-5 sm:px-6">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Riwayat Backup
</h3>
<p class="mt-1 max-w-2xl text-sm text-gray-500">
Daftar backup data yang telah dilakukan
</p>
</div>
<div class="border-t border-gray-200">
<div class="overflow-x-auto">
<table class="min-w-full divide-y divide-gray-200">
<thead class="bg-gray-50">
<tr>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ukuran</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
<th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
</tr>
</thead>
<tbody class="bg-white divide-y divide-gray-200" id="backup-history">
@forelse ($backups as $backup)
<tr>
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
{{ $backup->created_at->format('d F Y H:i') }}
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
{{ $backup->type == 'full' ? 'Backup Lengkap' : 'Backup Parsial' }}
</td>
@php
$bytes = $backup->size;
@endphp
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
{{ 
$bytes >= 1073741824 
? number_format($bytes / 1073741824, 1) . ' GB' 
: ($bytes >= 1048576
? number_format($bytes / 1048576, 1) . ' MB' 
: ($bytes >= 1024
? number_format($bytes / 1024, 1) . ' KB' 
: $bytes . ' bytes'
)
)
}}
</td>
<td class="px-6 py-4 whitespace-nowrap">
@if ($backup->status == 'success')
<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800">Berhasil</span>
@else
<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Gagal</span>
@endif
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
<a href="{{ route('backup.download', $backup->id) }}" class="text-emerald-600 hover:text-emerald-900 mr-3">
<i class="fas fa-download mr-1"></i> Unduh
</a>
<button class="text-red-600 hover:text-red-900 delete-backup" data-id="{{ $backup->id }}">
<i class="fas fa-trash mr-1"></i> Hapus
</button>
</td>
</tr>
@empty
<tr id="empty-backup-row">
    <td colspan="5" class="text-center text-sm text-gray-500 py-4" >
        Tidak ada data backup tersedia.
    </td>
</tr>
</tbody>
</table>
@endforelse
</div>
</div>
</div>

<div class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg hidden">
<div class="px-4 py-5 sm:px-6">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Pengaturan Backup Otomatis
</h3>
<p class="mt-1 max-w-2xl text-sm text-gray-500">
Atur jadwal backup otomatis untuk data inventori Anda
</p>
</div>
<div class="border-t border-gray-200 px-4 py-5 sm:p-6">
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
<div>
<label class="flex items-center">
<input type="checkbox" id="auto-backup" class="focus:ring-emerald-500 h-4 w-4 text-emerald-600 border-gray-300 rounded">
<span class="ml-2 text-sm text-gray-900">Aktifkan Backup Otomatis</span>
</label>
<p class="mt-1 text-xs text-gray-500">Sistem akan membuat backup secara otomatis sesuai jadwal</p>
</div>
<div>
<label for="backup-frequency" class="block text-sm font-medium text-gray-700">Frekuensi Backup</label>
<select id="backup-frequency" name="backup-frequency" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
<option value="daily">Harian</option>
<option value="weekly" selected>Mingguan</option>
<option value="monthly">Bulanan</option>
</select>
</div>
<div>
<label for="backup-time" class="block text-sm font-medium text-gray-700">Waktu Backup</label>
<input type="time" id="backup-time" name="backup-time" class="mt-1 focus:ring-emerald-500 focus:border-emerald-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md" value="02:00">
</div>
<div>
<label for="backup-retention" class="block text-sm font-medium text-gray-700">Masa Penyimpanan</label>
<select id="backup-retention" name="backup-retention" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
<option value="7">1 Minggu</option>
<option value="30" selected>1 Bulan</option>
<option value="90">3 Bulan</option>
<option value="365">1 Tahun</option>
</select>
</div>
</div>
<div class="mt-6">
<button type="button" id="save-settings" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
Simpan Pengaturan
</button>
</div>
</div>
</div>

</div>
</main>
</div>
</div>

<div class="fixed z-10 inset-0 overflow-y-auto hidden" id="confirm-restore-modal">
<div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
<div class="fixed inset-0 transition-opacity" aria-hidden="true">
<div class="absolute inset-0 bg-gray-500 opacity-75"></div>
</div>
<span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
<div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
<div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
<div class="sm:flex sm:items-start">
<div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
<i class="fas fa-exclamation-triangle text-red-600"></i>
</div>
<div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
<h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
Konfirmasi Restore Data
</h3>
<div class="mt-2">
<p class="text-sm text-gray-500">
Apakah Anda yakin ingin memulihkan data dari backup? Semua data saat ini akan digantikan dengan data dari file backup. Tindakan ini tidak dapat dibatalkan.
</p>
</div>
</div>
</div>
</div>
<div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
<button type="button" id="confirm-restore" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
Ya, Restore Data
</button>
<button type="button" id="cancel-restore" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
Batal
</button>
</div>
</div>
</div>
</div>


<script>
function refreshEmptyRow() {
  const tbody = $('#backup-history');
  const emptyRowId = 'empty-backup-row';

  if (tbody.find('tr').length === 0) {
  
    tbody.append(`
      <tr id="${emptyRowId}">
        <td colspan="5" class="text-center text-sm text-gray-500 py-4">
          Tidak ada data backup tersedia.
        </td>
      </tr>
    `);
  } else {
    tbody.find(`#${emptyRowId}`).remove();
  }
}


function simulateProgress(start, end, callback) {
let progress = start;
const interval = setInterval(function() {
progress += 5;
$('#progress-bar').css('width', progress + '%');
$('#progress-status').text('Memproses: ' + progress + '%');

if (progress >= end) {
clearInterval(interval);
if (callback) callback();
}
}, 100);
}	
function formatFileSize(bytes) {
if (bytes >= 1073741824) { 
return (bytes / 1073741824).toFixed(1) + ' GB';
} else if (bytes >= 1048576) { 
return (bytes / 1048576).toFixed(1) + ' MB';
} else if (bytes >= 1024) { 
return (bytes / 1024).toFixed(1) + ' KB';
} else {
return bytes + ' bytes';
}
}

// Backup button
$('#backup-btn').click(function() {
$('#progress-title').text('Membuat Backup Data');
$('#progress-section').removeClass('hidden');

$.post("{{ route('backup.now') }}", {_token: '{{ csrf_token() }}'}, function(res) { 
if(res.success) {
simulateProgress(0, 100, function() {
$('#progress-status').html('Backup berhasil! <span class="font-medium">' + res.filename + '</span> telah dibuat.');

const now = new Date();
const day = now.getDate();
const monthNames = [
  'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];
const month = monthNames[now.getMonth()];
const year = now.getFullYear();
const hours = now.getHours().toString().padStart(2, '0');
const minutes = now.getMinutes().toString().padStart(2, '0');
const formattedDate = `${day} ${month} ${year} ${hours}:${minutes}`;
$('#last-backup').text(formattedDate);


const newRow = `
<tr>
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formattedDate}</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Backup Lengkap</td>

<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatFileSize(res.size)}</td>

<td class="px-6 py-4 whitespace-nowrap">
<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800">Berhasil</span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">


<a href="/backup/download/${res.id}" class="text-emerald-600 hover:text-emerald-900 mr-3 download-backup" data-id="${res.id}" data-file="${res.filename}">
<i class="fas fa-download mr-1"></i> Unduh</a>
<button class="text-red-600 hover:text-red-900 delete-backup" data-id="${res.id}" data-file="${res.filename}"><i class="fas fa-trash mr-1"></i> Hapus</button>
</td>
</tr>
`;
$('#backup-history').prepend(newRow);
refreshEmptyRow();
});
} else {
showToast('danger','Gagal membuat backup');
}
});
});

$(document).on('click', '.download-backup', function() {
const fileName = $(this).data('file');
window.location.href = `/backup/download/${fileName}`;
});


$(document).on('click', '.delete-backup', function() {
const fileName = $(this).data('file');
const id = $(this).data('id');
const btn = $(this); 
showConfirm('Apakah Anda yakin ingin menghapus backup ini?', {
confirmText: 'Hapus',
cancelText: 'Batal'
}).then(()=>{
$.ajax({
url: `/backup/${id}`,
type: 'DELETE',
data: {_token: '{{ csrf_token() }}'},
success: function(res) {
if(res.success) {
showToast('success','Backup berhasil dihapus.');
$("#empty-backup").addClass("hidden");
btn.closest('tr').remove();
if ($('table tbody tr').length === 0) {
refreshEmptyRow();
}
} else {
showToast('danger','Gagal menghapus backup.');
}
}

});

}).catch(() => {
showToast('warning', 'Penghapusan dibatalkan.');
});
});

$('#restore-file').on('change', function () {
  const file = this.files[0];
  const maxSize = 2 * 1024 * 1024 * 1024;

  $('#file-preview').text('');
  $('#file-error').text('').hide();

  if (file) {
    const fileName = file.name;
    const fileExt = fileName.split('.').pop().toLowerCase();

    if (fileExt !== 'zip') {
      $('#file-error').text('Hanya file ZIP yang diperbolehkan.').show();
      $(this).val('');
      return;
    }

    $('#file-preview').text(`File: ${fileName}`);

    if (file.size > maxSize) {
      $('#file-error')
        .text('Ukuran file melebihi batas maksimum 2GB.')
        .show();
      $(this).val('');
      $('#file-preview').text('');
    }
  }
});

$('#restore-btn').click(function() {
const fileInput = $('#restore-file')[0];
if(fileInput.files.length === 0) {
showToast('warning','Pilih file backup terlebih dahulu!');;
return;
}

$('#confirm-restore-modal').removeClass('hidden');
});
$('#confirm-restore').click(function() {
$('#confirm-restore-modal').addClass('hidden');
$('#progress-title').text('Memulihkan Data');
$('#progress-section').removeClass('hidden');

let formData = new FormData();
formData.append('_token', '{{ csrf_token() }}');
formData.append('backup_file', $('#restore-file')[0].files[0]);

$.ajax({
url: "{{ route('backup.restore') }}",
method: 'POST',
data: formData,
processData: false,
contentType: false,
success: function(res) {
simulateProgress(0, 100, function() {
if(res.success) {
$('#progress-status').html('Restore berhasil! Data telah dipulihkan dari backup.');
setTimeout(() => {
showToast('success','Data berhasil dipulihkan! Sistem akan reload.');
location.reload();
}, 1000);
} else {
showToast('danger','Restore gagal: ' + res.message);
}
});
}
});
});
$('#cancel-restore').click(function() {
$('#confirm-restore-modal').addClass('hidden');
});

</script>

</body>
</html>