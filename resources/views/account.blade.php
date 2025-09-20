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
.password-toggle {
cursor: pointer;
}
</style>
</head>
<body class="bg-gray-50">
<!-- Manajemen Akun Page -->
<div id="manajemen-akun-page" class="min-h-screen flex">
@include('components.sidebar')
<div class="flex-1 overflow-auto">
@include('components.header')
<main class="flex-1 p-6">
<div class="max-w-4xl mx-auto">
<div class="md:flex md:items-center md:justify-between">
<div class="flex-1 min-w-0">
<h1 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
Manajemen Akun
</h1>
<p class="mt-2 text-sm text-gray-500">
Kelola informasi akun Anda dan preferensi pengguna
</p>
</div>
</div>

<div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
<div class="px-4 py-5 sm:px-6">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Informasi Profil
</h3>
<p class="mt-1 max-w-2xl text-sm text-gray-500">
Data pribadi dan informasi kontak
</p>
</div>
<div class="border-t border-gray-200">
	<input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_token">
	<input type="hidden" name="id" value="{{$data['id']}}"/>
	
<form id="profile-form">

<div class="px-4 py-5 sm:p-6">
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
<div class="sm:col-span-2">
<label for="username" class="block text-sm font-medium text-gray-700">Username</label>
<input type="text" name="username" id="username" class="mt-1 pb-2 focus:ring-emerald-500 focus:border-emerald-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md" value="{{$data['username']}}" disabled>
<p class="mt-1 text-xs text-gray-500">Username tidak dapat diubah</p>
</div>

<div>
<label for="fullname" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
<input type="text" name="fullname" id="fullname" class="mt-1 w-full sm:w-64 px-3 py-2 border rounded-md  focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500" value="{{$data['fullname']}}"  required>
</div>

<div>
<label for="email" class="block text-sm font-medium text-gray-700">Email</label>
<input type="email" name="email" id="email" class="mt-1 w-full sm:w-64 px-3 py-2 border rounded-md  focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500" value="{{$data['email']}}"  required>
</div>

<div>
<label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
<input type="tel" name="telephone" id="phone" class="mt-1 w-full sm:w-64 px-3 py-2 border rounded-md  focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500" value="{{$data['telephone']}}" >
</div>

<div class="sm:col-span-2">
<label for="photo" class="block text-sm font-medium text-gray-700">Foto Profil</label>
<div class="mt-1 flex items-center">
<span class="h-12 w-12 rounded-full overflow-hidden bg-gray-100">
<div id="image-preview">
<img 
id="preview-thumbnail"
src="{{ !empty($data['profile_photo']) ? $data['profile_photo'] : 'https://ui-avatars.com/api/?name=' . urlencode($data['fullname']) . '&background=10b981&color=fff' }}"
alt="Profile {{ $data['fullname'] }}"
class="h-full w-full"
/>
</div>

</span>

<label for="image-upload"
class="ml-5 bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
Ubah
</label>

</div>

<div>
<label class="block text-sm font-medium text-gray-700 mb-1">Upload Gambar</label>

<input type="file" id="image-upload" name="profile_photo" accept="image/*" class="hidden" >

<!-- Error Message -->
<p id="upload-error" class="text-sm text-red-500 mt-1 hidden"></p>

</div>
    
</div>
</div>
</div>
<div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
<button type="submit" id="simpan-perubahan" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
Simpan Perubahan
</button>
</div>
</form>

</div>
</div>

<!-- Password Section -->
<div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
<div class="px-4 py-5 sm:px-6">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Ubah Password
</h3>
<p class="mt-1 max-w-2xl text-sm text-gray-500">
Perbarui kata sandi Anda untuk menjaga keamanan akun
</p>
</div>
<div class="border-t border-gray-200">
<form id="password-form">

<div class="px-4 py-5 sm:p-6">
<div class="grid grid-cols-1 gap-5">
<div>
<label for="current-password" class="block text-sm font-medium text-gray-700">Password Saat Ini</label>
<div class="mt-1 relative rounded-md">
<input type="password" name="current-password" id="current-password" class="w-full sm:w-64 px-3 py-2 border rounded-md  focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500" placeholder="Password sekarang" required>
<div class="absolute inset-y-0 right-0 pr-3 flex items-center">
<i class="fas fa-eye-slash password-toggle text-gray-400"></i>
</div>
</div>
</div>

<div>
<label for="new-password" class="block text-sm font-medium text-gray-700">Password Baru</label>
<div class="mt-1 relative rounded-md ">
<input type="password" name="new-password" id="new-password" class="w-full sm:w-64 px-3 py-2 border rounded-md  focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500" placeholder="Password baru" required>
<div class="absolute inset-y-0 right-0 pr-3 flex items-center">
<i class="fas fa-eye-slash password-toggle text-gray-400"></i>
</div>
</div>
<p class="mt-1 text-xs text-gray-500">Minimal 6 karakter, mengandung huruf besar, huruf kecil, dan angka</p>
</div>

<div>
<label for="confirm-password" class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
<div class="mt-1 relative rounded-md ">
<input type="password" name="confirm-password" id="confirm-password" class="w-full sm:w-64 px-3 py-2 border rounded-md  focus:outline-none  focus:ring-emerald-500 focus:border-emerald-500" placeholder="Konfirmasi password baru" required>
<div class="absolute inset-y-0 right-0 pr-3 flex items-center">
<i class="fas fa-eye-slash password-toggle text-gray-400"></i>
</div>
</div>
</div>
</div>
</div>
<div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
<button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
Ubah Password
</button>
</div>
</form>
</div>
</div>

<!-- Preference Section -->
<div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
<div class="px-4 py-5 sm:px-6">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Preferensi Pengguna
</h3>
<p class="mt-1 max-w-2xl text-sm text-gray-500">
Sesuaikan pengalaman penggunaan aplikasi
</p>
</div>
<div class="border-t border-gray-200">
<form id="preference-form">
<div class="px-4 py-5 sm:p-6">
<div class="grid grid-cols-1 gap-5">
<div class="hidden">
<label class="flex items-center">
<input type="checkbox" class="focus:ring-emerald-500 h-4 w-4 text-emerald-600 border-gray-300 rounded" checked>
<span class="ml-2 text-sm text-gray-900">Notifikasi Email</span>
</label>
<p class="mt-1 text-xs text-gray-500">Kirim pemberitahuan via email untuk stok menipis dan aktivitas penting</p>
</div>

<div class="hidden">
<label class="flex items-center">
<input type="checkbox" class="focus:ring-emerald-500 h-4 w-4 text-emerald-600 border-gray-300 rounded" id="active-notification-browser">
<span class="ml-2 text-sm text-gray-900">Notifikasi Browser</span>
</label>
<p class="mt-1 text-xs text-gray-500">Tampilkan pemberitahuan di browser untuk aktivitas sistem</p>
</div>

<div class="hidden">
<label for="language" class="block text-sm font-medium text-gray-700">Bahasa</label>
@php
    $selectedLanguage = $data['language'] ?? 'id';
@endphp

<select id="language" name="language" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm ">
    <option value="id" {{ $selectedLanguage === 'id' ? 'selected' : '' }}>Bahasa Indonesia</option>
    <option value="en" {{ $selectedLanguage === 'en' ? 'selected' : '' }}>English</option>
</select>

</div>

<div>
<label for="timezone" class="block text-sm font-medium text-gray-700">Zona Waktu</label>
@php
    $timezone = $data['timezone'] ?? 'Asia/Jakarta';

    $selectedZone = match ($timezone) {
        'Asia/Jakarta' => 'WIB',
        'Asia/Makassar' => 'WITA',
        'Asia/Jayapura' => 'WIT',
        default => 'WIB', // fallback
    };
@endphp

<select id="timezone" name="timezone" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
    <option value="WIB" {{ $selectedZone === 'WIB' ? 'selected' : '' }}>WIB (UTC+7)</option>
    <option value="WITA" {{ $selectedZone === 'WITA' ? 'selected' : '' }}>WITA (UTC+8)</option>
    <option value="WIT" {{ $selectedZone === 'WIT' ? 'selected' : '' }}>WIT (UTC+9)</option>
</select>


</div>
</div>
</div>
<div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
<button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
Simpan Preferensi
</button>
</div>
</form>

</div>
</div>

<!-- Danger Zone -->
<div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg border border-red-200 hidden">
<div class="px-4 py-5 sm:px-6 bg-red-50">
<h3 class="text-lg leading-6 font-medium text-red-800">
Zona Berbahaya
</h3>
<p class="mt-1 max-w-2xl text-sm text-red-600">
Tindakan ini tidak dapat dibatalkan. Harap berhati-hati.
</p>
</div>
<div class="border-t border-red-200 px-4 py-5 sm:p-6">
<div class="grid grid-cols-1 gap-4">
<div>
<h4 class="text-sm font-medium text-gray-900">Hapus Akun</h4>
<p class="text-sm text-gray-500">Akun Anda akan dihapus secara permanen. Semua data akan dihilangkan dari server kami.</p>
<button type="button" class="mt-2 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
Hapus Akun Saya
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
$('.password-toggle').click(function() {
const input = $(this).closest('.relative').find('input');
const type = input.attr('type') === 'password' ? 'text' : 'password';
input.attr('type', type);
$(this).toggleClass('fa-eye fa-eye-slash');
});

$('#profile-form').on('submit', function (e) {
e.preventDefault();

let form = $(this)[0];
let formData = new FormData(form);
let id = $('input[name="id"]').val();
 
$("#simpan-perubahan").prop('disabled', true).text('Memproses...');
    
$.ajax({
url: '/account/' + id,
type: 'POST',
data: formData,
processData: false,
contentType: false,
headers: {
'X-CSRF-TOKEN': $('#csrf_token').val(),
'X-HTTP-Method-Override': 'PUT'
},
success: function (response) {
showToast('success','Update data berhasil');
$("#userFullnameHeader").text("");
$("#userFullnameHeader").text($("#fullname").val());
$("#userProfileHeader").attr("src",$("#preview-thumbnail").attr("src"));

 $("#simpan-perubahan").prop('disabled', false).text('Simpan');
},
error: function (xhr) {
if (xhr.status === 422) {
let errors = xhr.responseJSON.errors;
showToast("danger","Validasi gagal silahkan coba lagi");
 $("#simpan-perubahan").prop('disabled', false).text('Simpan');
} else if (xhr.responseJSON && xhr.responseJSON.message) {
showToast('danger','Terjadi kesalahan silahkan hubungi developer');
 $("#simpan-perubahan").prop('disabled', false).text('Simpan');
} else {
showToast('danger','Terjadi kesalahan saat menyimpan data.');
 $("#simpan-perubahan").prop('disabled', false).text('Simpan');
}
}
});
});

$('#password-form').on('submit', function (e) {
    e.preventDefault();
    let form = $(this)[0];
    let formData = new FormData(form);
    let id = $('input[name="id"]').val();
 
if ($("#new-password").val().length < 6) {
showToast('warning','Password baru harus minimal 6 karakter!');
return;
}
    formData.append('current_password', $('#current-password').val());
    formData.append('new_password', $('#new-password').val());
    formData.append('confirm_password', $('#confirm-password').val());

    // Optional: disable tombol saat submit
    const submitBtn = $(this).find('button[type="submit"]');
    submitBtn.prop('disabled', true).text('Memproses...');

    $.ajax({
        url: '/account/' + id,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('#csrf_token').val(),
            'X-HTTP-Method-Override': 'PUT'
        },
        success: function (response) {
            showToast('success', 'Password berhasil diubah');
            submitBtn.prop('disabled', false).text('Ubah Password');

            // Optional: reset input field
            $('#password-form')[0].reset();
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                showToast("danger", "Validasi gagal. Silakan periksa kembali.");
            } else if (xhr.status === 400 && xhr.responseJSON.message) {
                showToast('danger', xhr.responseJSON.message);
            } else {
                showToast('danger', 'Terjadi kesalahan saat mengubah password.');
            }
            submitBtn.prop('disabled', false).text('Ubah Password');
        }
    });
});
$('#preference-form').on('submit', function (e) {
    e.preventDefault();

    let form = $(this)[0];
    let formData = new FormData(form);
    let id = $('input[name="id"]').val();

    const submitBtn = $(this).find('button[type="submit"]');
    submitBtn.prop('disabled', true).text('Menyimpan...');

    // Konversi opsi timezone (WIB → Asia/Jakarta, dll)
    const timezoneMap = {
        'WIB': 'Asia/Jakarta',
        'WITA': 'Asia/Makassar',
        'WIT': 'Asia/Jayapura'
    };

    const selectedTimezone = $('#timezone').val();
    formData.set('timezone', timezoneMap[selectedTimezone] || 'Asia/Jakarta');

    $.ajax({
        url: '/account/' + id,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('#csrf_token').val(),
            'X-HTTP-Method-Override': 'PUT'
        },
        success: function (response) {
            showToast('success', 'Preferensi berhasil disimpan');
            submitBtn.prop('disabled', false).text('Simpan Preferensi');
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                showToast("danger", "Validasi gagal. Silakan cek input Anda.");
            } else {
                showToast("danger", "Terjadi kesalahan saat menyimpan preferensi.");
            }
            submitBtn.prop('disabled', false).text('Simpan Preferensi');
        }
    });
});
 previewImg('#image-upload', '#image-preview', '#preview-thumbnail');
 });
 
</script>



</body>
</html>