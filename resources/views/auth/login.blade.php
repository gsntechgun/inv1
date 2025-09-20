<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>{{$title}}</title>
<script src="{{ asset('js/tailwindcss3.4.17.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/jquery-3.6.0.min.js') }}?v={{ time() }}"></script>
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

<div id="login-page" class="page min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
<div class="max-w-md w-full space-y-8 p-8 bg-white rounded-xl shadow-lg">
<div>
<div class="flex justify-center">
<div class="w-16 h-16 bg-emerald-500 rounded-full flex items-center justify-center">
<i class="fas fa-boxes text-white text-2xl"></i>
</div>
</div>
<h2 class="mt-6 text-center text-3xl font-bold text-gray-900">
Sistem Inventoriku
</h2>
<p class="mt-2 text-center text-sm text-gray-600">
Silakan masuk ke akun Anda
</p>
</div>


<form method="POST" action="{{ route("login") }}" class="mt-8 space-y-6" id="login-form">

 <input type="hidden" name="_token" value="{{ csrf_token() }}" />
    
<div class="rounded-md shadow-sm -space-y-px">
<div>
<label for="login" class="sr-only">Email /Telephone</label>
<input id="username" name="login" type="text" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 focus:z-10 sm:text-sm" placeholder="Email or phone">
</div>
<div class="relative">
<label for="password" class="sr-only">Password</label>
<input id="password" name="password" type="password" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 focus:z-10 sm:text-sm" placeholder="Password">
<div class="absolute inset-y-0 right-0 pr-3 flex items-center z-10">

<i class="fas fa-eye-slash password-toggle text-gray-400"></i>
</div>
</div>
</div>

<div class="flex items-center">
<div class="text-sm">
<a href="/reset-password" class="font-medium text-emerald-600 hover:text-emerald-500">
Lupa password?
</a>
</div>
</div>

<div>
<button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
<span class="absolute left-0 inset-y-0 flex items-center pl-3">
<i class="fas fa-lock-open text-emerald-400 group-hover:text-emerald-300"></i>
</span>
Masuk
</button>
</div>

<div class="text-center text-sm text-gray-600 mt-4">
<p>Gunakan username: <span class="font-medium">admin</span> dan password: <span class="font-medium">admin</span></p>
</div>
</form>

</div>
</div>

<script>
$('.password-toggle').click(function() {
const input = $(this).closest('.relative').find('input');
const type = input.attr('type') === 'password' ? 'text' : 'password';
input.attr('type', type);
$(this).toggleClass('fa-eye fa-eye-slash');
});

$(document).ready(function() {
$('#login-form').on('submit', function (e) {
    e.preventDefault(); 

    var form = $(this);
    var url = form.attr('action');
    var formData = form.serialize();
  var $btn = form.find('button[type="submit"]');
   $btn.prop('disabled', true).text('Memproses...');

    $.ajax({
        type: "POST",
        url: url,
        data: formData,
        success: function (response) {

        if (response.status === true) {
showToast("success","Login berhasil!");
                
        setTimeout(function () {
      window.location.href = '/dashboard';
        }, 700);
             
            } else {
         showToast('danger', response.message || 'Login gagal, silakan coba lagi.');
            }
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                var errors = xhr.responseJSON.errors;
                var messages = Object.values(errors).map(function (msgArr) {
                    return msgArr.join(', ');
                }).join('<br>');
                showToast('danger', messages);
            } else{
          showToast('danger', 'Email / telepon atau password anda salah.');

            }
        },
        
complete: function () {
     $btn.prop('disabled', false).text('Masuk');
        }
        
    });
});

});
</script>

</body>
</html>