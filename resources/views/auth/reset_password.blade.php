<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{$title}}</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="{{ asset('js/tailwindcss3.4.17.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/jquery-3.6.0.min.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/uiInteractions.js') }}?v={{ time() }}"></script>
<link rel="stylesheet" href="{{ asset('fontawesome-free-6.4.0-web/css/all.min.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('web/inter.css') }}?v={{ time() }}">
<style>
body {
font-family: 'Inter', sans-serif;
}
.otp-input {
width: 50px;
height: 50px;
text-align: center;
font-size: 1.5rem;
font-weight: bold;
margin: 0 5px;
border: 2px solid #d1d5db;
border-radius: 10px;
transition: all 0.3s;
}
.otp-input:focus {
border-color: #10b981;
box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
outline: none;
}
.password-toggle {
cursor: pointer;
}
.modal {
transition: all 0.3s ease;
}
</style>
</head>
<body class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">

<div class="max-w-md w-full space-y-8 p-8 bg-white rounded-xl shadow-lg">
<!-- Logo & Title -->
<div>
<div class="flex justify-center">
<div class="w-16 h-16 bg-emerald-500 rounded-full flex items-center justify-center">
<i class="fas fa-boxes text-white text-2xl"></i>
</div>
</div>
<h2 class="mt-6 text-center text-3xl font-bold text-gray-900">
Lupa Password
</h2>
<p class="mt-2 text-center text-sm text-gray-600">
Masukkan nomor WhatsApp Anda untuk menerima kode OTP
</p>
</div>

<!-- Form Input WhatsApp -->
<form class="mt-8 space-y-6" id="whatsapp-form">
<div class="rounded-md shadow-sm -space-y-px">
<div class="relative">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<i class="fas fa-whatsapp text-gray-400"></i>
</div>
<input id="whatsapp" name="whatsapp" type="tel" required class="appearance-none relative block w-full  pr-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 focus:z-10 sm:text-sm text-center" placeholder="(cth: 081234567890)">
</div>
</div>

<div>
<button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
<span class="absolute left-0 inset-y-0 flex items-center pl-3">
<i class="fas fa-paper-plane text-emerald-400 group-hover:text-emerald-300"></i>
</span>
Kirim Kode OTP
</button>
</div>

<div class="text-center">
<a href="/login" class="font-medium text-emerald-600 hover:text-emerald-500">
<i class="fas fa-arrow-left mr-1"></i> Kembali ke Login
</a>
</div>
</form>
</div>

<!-- OTP Modal -->
<div class="fixed z-10 inset-0 overflow-y-auto hidden" id="otp-modal">
<div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
<div class="fixed inset-0 transition-opacity" aria-hidden="true">
<div class="absolute inset-0 bg-gray-500 opacity-75"></div>
</div>
<span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
<div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full">
<div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
<div class="sm:flex sm:items-start">
<div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-emerald-100 sm:mx-0 sm:h-10 sm:w-10">
<i class="fas fa-sms text-emerald-600"></i>
</div>
<div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Verifikasi OTP
</h3>
<div class="mt-4">
<p class="text-sm text-gray-500">
Masukkan 6 digit kode OTP yang telah dikirim ke WhatsApp Anda di
<span id="phone-number" class="font-semibold"></span>
</p>
<div class="mt-6 flex justify-center">
<input type="text" class="otp-input" maxlength="1" data-index="1" autocomplete="off">
<input type="text" class="otp-input" maxlength="1" data-index="2" autocomplete="off">
<input type="text" class="otp-input" maxlength="1" data-index="3" autocomplete="off">
<input type="text" class="otp-input" maxlength="1" data-index="4" autocomplete="off">
<input type="text" class="otp-input" maxlength="1" data-index="5" autocomplete="off">
<input type="text" class="otp-input" maxlength="1" data-index="6" autocomplete="off">
</div>
<input type="hidden" id="otp-code">
<div class="mt-4 flex items-center justify-between">
<p class="text-xs text-gray-500" id="countdown">
Kirim ulang OTP dalam: <span id="timer">02:00</span>
</p>
<a href="#" class="text-xs font-medium text-emerald-600 hover:text-emerald-500 hidden" id="resend-otp">
Kirim Ulang OTP
</a>
</div>
<div class="mt-4 bg-emerald-50 p-3 rounded-md hidden" id="otp-error">
<div class="flex">
<div class="flex-shrink-0">
  <i class="fas fa-exclamation-circle text-emerald-400"></i>
</div>
<div class="ml-3">
  <p class="text-sm text-emerald-700" id="error-message">
      Kode OTP tidak valid. Silakan coba lagi.
  </p>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
<button type="button" id="verify-otp" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-emerald-600 text-base font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:ml-3 sm:w-auto sm:text-sm">
Verifikasi
</button>
<button type="button" id="cancel-otp" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
Batal
</button>
</div>
</div>
</div>
</div>

<!-- New Password Modal -->
<div class="fixed z-10 inset-0 overflow-y-auto hidden" id="password-modal">
<div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
<div class="fixed inset-0 transition-opacity" aria-hidden="true">
<div class="absolute inset-0 bg-gray-500 opacity-75"></div>
</div>
<span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
<div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full">
<div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
<div class="sm:flex sm:items-start">
<div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-emerald-100 sm:mx-0 sm:h-10 sm:w-10">
<i class="fas fa-lock text-emerald-600"></i>
</div>
<div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Buat Password Baru
</h3>
<div class="mt-4">
<p class="text-sm text-gray-500">
Silakan buat password baru untuk akun Anda
</p>
<div class="mt-4 space-y-4">
<div>
<label for="new-password" class="block text-sm font-medium text-gray-700">Password Baru</label>
<div class="mt-1 relative rounded-md shadow-sm">
  <input type="password" name="new-password" id="new-password" class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 focus:z-10 sm:text-sm" placeholder="Password baru" required>
  
  <div class="absolute inset-y-0 right-0 pr-3 flex items-center z-10">
      <i class="fas fa-eye-slash password-toggle text-gray-400"></i>
  </div>
</div>
<p class="mt-1 text-xs text-gray-500">Minimal 6 karakter, pastikan mengandung huruf besar, huruf kecil, dan angka</p>
</div>

<div>
<label for="confirm-password" class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
<div class="mt-1 relative rounded-md shadow-sm">
  <input type="password" name="confirm-password" id="confirm-password" class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 focus:z-10 sm:text-sm" placeholder="konfirmasi password baru" required>
  <div class="absolute inset-y-0 right-0 pr-3 flex items-center z-10">
      <i class="fas fa-eye-slash password-toggle text-gray-400"></i>
  </div>
</div>
</div>
</div>
<div class="mt-4 bg-red-50 p-3 rounded-md hidden" id="password-error">
<div class="flex">
<div class="flex-shrink-0">
  <i class="fas fa-exclamation-circle text-red-400"></i>
</div>
<div class="ml-3">
  <p class="text-sm text-red-700" id="password-error-message">
      Password tidak sesuai. Silakan coba lagi.
  </p>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
<button type="button" id="save-password" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-emerald-600 text-base font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:ml-3 sm:w-auto sm:text-sm">
Simpan Password
</button>
<button type="button" id="cancel-password" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
Batal
</button>
</div>
</div>
</div>
</div>

<!-- Success Modal -->
<div class="fixed z-10 inset-0 overflow-y-auto hidden" id="success-modal">
<div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
<div class="fixed inset-0 transition-opacity" aria-hidden="true">
<div class="absolute inset-0 bg-gray-500 opacity-75"></div>
</div>
<span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
<div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full">
<div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
<div class="sm:flex sm:items-start">
<div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-emerald-100 sm:mx-0 sm:h-10 sm:w-10">
<i class="fas fa-check text-emerald-600"></i>
</div>
<div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
<h3 class="text-lg leading-6 font-medium text-gray-900">
Password Berhasil Diubah!
</h3>
<div class="mt-4">
<p class="text-sm text-gray-500">
Password Anda telah berhasil diubah. Silakan login dengan password baru Anda.
</p>
</div>
</div>
</div>
</div>
<div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
<button type="button" id="go-to-login" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-emerald-600 text-base font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:ml-3 sm:w-auto sm:text-sm">
Login Sekarang
</button>
</div>
</div>
</div>
</div>

<script>
	$(document).ready(function() {
  // Variables
  let countdownInterval;
  let timeLeft = 120;
  let isCountingDown = false;

  // Restore state on page load
  function restoreState() {
    const storedPhone = sessionStorage.getItem('phone');
    const storedOtp = sessionStorage.getItem('otpValue');
    const otpModalVisible = sessionStorage.getItem('otpModal') === 'true';
    const passwordModalVisible = sessionStorage.getItem('passwordModal') === 'true';
    const storedExpiresAt = sessionStorage.getItem('expiresAt');

    if (storedPhone) {
      $('#whatsapp').val(storedPhone);
      $('#phone-number').text(storedPhone);
    }

    if (storedOtp) {
      // Restore OTP inputs per digit
      storedOtp.split('').forEach((digit, idx) => {
        $(`.otp-input[data-index="${idx + 1}"]`).val(digit);
      });
      updateOTPValue();
    }

    if (otpModalVisible) {
      $('#otp-modal').removeClass('hidden');
      if (storedExpiresAt) {
        const now = Date.now();
        const expireTimestamp = parseInt(storedExpiresAt, 10);
        timeLeft = Math.floor((expireTimestamp - now) / 1000);
        if (timeLeft > 0) {
          $('#countdown').removeClass('hidden');
          $('#resend-otp').addClass('hidden');
          startCountdown();
        } else {
          $('#countdown').addClass('hidden');
          $('#resend-otp').removeClass('hidden');
        }
      }
    }

    if (passwordModalVisible) {
      $('#password-modal').removeClass('hidden');
    }
  }

  // Password toggle visibility
  $(document).on('click', '.password-toggle', function() {
    const input = $(this).closest('.relative').find('input');
    const type = input.attr('type') === 'password' ? 'text' : 'password';
    input.attr('type', type);
    $(this).toggleClass('fa-eye fa-eye-slash');
  });

  $('#whatsapp-form').on('submit', function(e) {
    e.preventDefault();

    const whatsapp = $('#whatsapp').val().trim();

    // Simple validation
    if (!whatsapp) {
    showToast('warning','Harap masukkan nomor WhatsApp!');
      return;
    }

    sessionStorage.setItem('phone', whatsapp);

    // Simulate sending OTP to server
    simulateSendOTP(whatsapp);
  });

  // OTP input handling
  $('.otp-input').on('input', function() {
    const value = $(this).val();
    const index = parseInt($(this).data('index'));

    if (value.length === 1) {
      if (index < 6) {
        $(`.otp-input[data-index="${index + 1}"]`).focus();
      }
      updateOTPValue();
    }
  });

  $('.otp-input').on('keydown', function(e) {
    const index = parseInt($(this).data('index'));
    if (e.key === 'Backspace' && !$(this).val() && index > 1) {
      $(`.otp-input[data-index="${index - 1}"]`).focus();
    }
  });

  // Verify OTP button
  $('#verify-otp').click(function() {
    const enteredOTP = $('#otp-code').val();
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    const phone = $('#whatsapp').val();

    if (enteredOTP.length !== 6) {
      showToast('warning','Masukkan kode OTP lengkap 6 digit');
      return;
    }

    $.ajax({
      url: '/verify-otp',
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
      },
      contentType: 'application/json',
      data: JSON.stringify({
        phone: phone,
        otp: enteredOTP
      }),
      success: function(res) {
        if (res.success) {
          $('#otp-modal').addClass('hidden');
          $('#password-modal').removeClass('hidden');
          clearInterval(countdownInterval);
          sessionStorage.setItem('otpModal', 'false');
          sessionStorage.setItem('passwordModal', 'true');
          sessionStorage.removeItem('otpValue');
          sessionStorage.removeItem('expiresAt');
        } else {
          $('#otp-error').removeClass('hidden');
          $('.otp-input').val('');
          $('.otp-input[data-index="1"]').focus();
          updateOTPValue();
        }
      },
      error: function(err) {
        showToast("error","OTP tidak valid");
      }
    });
  });

  // Cancel OTP button
  $('#cancel-otp').click(function() {
    $('#otp-modal').addClass('hidden');
    clearInterval(countdownInterval);
    sessionStorage.removeItem('otpModal');
    sessionStorage.removeItem('otpValue');
    sessionStorage.removeItem('expiresAt');
  });

  // Save password button
  $('#save-password').click(function() {
    const newPassword = $('#new-password').val();
    const confirmPassword = $('#confirm-password').val();

    // Simple validation
    if (!newPassword || !confirmPassword) {
      $('#password-error-message').text('Harap isi semua field!');
      $('#password-error').removeClass('hidden');
      return;
    }

    if (newPassword !== confirmPassword) {
      $('#password-error-message').text('Password tidak cocok!');
      $('#password-error').removeClass('hidden');
      return;
    }

    if (newPassword.length < 6) {
      $('#password-error-message').text('Password minimal 6 karakter!');
      $('#password-error').removeClass('hidden');
      return;
    }

    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    const phone = $('#whatsapp').val();

    $.ajax({
      url: '/reset-password',
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
      },
      contentType: 'application/json',
      data: JSON.stringify({
        phone: phone,
        password: newPassword,
        password_confirmation: confirmPassword
      }),
      success: function(res) {
        $('#password-modal').addClass('hidden');
        $('#success-modal').removeClass('hidden');
        sessionStorage.clear();
      },
      error: function(err) {
        $('#password-error-message').text('Gagal menyimpan password.');
        $('#password-error').removeClass('hidden');
      }
    });
  });

  // Cancel password button
  $('#cancel-password').click(function() {
    $('#password-modal').addClass('hidden');
    sessionStorage.removeItem('passwordModal');
  });

  $('#go-to-login').click(function() {
    window.location.href = '/login';
  });

  $('#resend-otp').click(function(e) {
    e.preventDefault();
    const phone = $('#whatsapp').val();
    if (!phone) {
      showToast('warning','Masukkan nomor WhatsApp dulu!');
      return;
    }
    simulateSendOTP(phone);
    $('#resend-otp').addClass('hidden');
    $('#countdown').removeClass('hidden');
  });

  // Simulate sending OTP via AJAX
  function simulateSendOTP(phoneNumber) {
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    let formattedPhone = phoneNumber.trim();

    $('#whatsapp-form button').html('Mengirim OTP...');
    $('#whatsapp-form button').prop('disabled', true);

    $.ajax({
      url: '/request-otp',
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
      },
      contentType: 'application/json',
      data: JSON.stringify({ phone: formattedPhone }),
      success: function(res) {
        $('#whatsapp-form button').html('Kirim Kode OTP');
        $('#whatsapp-form button').prop('disabled', false);

        $('#phone-number').text(formattedPhone);
        $('#otp-modal').removeClass('hidden');

        sessionStorage.setItem('phone', formattedPhone);
        sessionStorage.setItem('otpModal', 'true');

        if (res.expires_at) {
          const serverExpireTimestamp = res.expires_at * 1000;
          const now = Date.now();
          timeLeft = Math.floor((serverExpireTimestamp - now) / 1000);
          sessionStorage.setItem('expiresAt', serverExpireTimestamp.toString());

          if (timeLeft > 0) {
            $('#countdown').removeClass('hidden');
            $('#resend-otp').addClass('hidden');
            startCountdown();
          }
        }
      },
      error: function(err) {
        $('#whatsapp-form button').html('Kirim Kode OTP');
        $('#whatsapp-form button').prop('disabled', false);

        if (err.status === 429) {
          showToast("warning", err.responseJSON.message);
          $('#otp-modal').removeClass('hidden');

          if (err.responseJSON.expires_at) {
            const serverExpireTimestamp = err.responseJSON.expires_at * 1000;
            const now = Date.now();
            timeLeft = Math.floor((serverExpireTimestamp - now) / 1000);
            sessionStorage.setItem('expiresAt', serverExpireTimestamp.toString());

            if (timeLeft > 0) {
              $('#countdown').removeClass('hidden');
              $('#resend-otp').addClass('hidden');
              startCountdown();
            }
          }
        }
      }
    });
  }

  // Update OTP value to hidden input
  function updateOTPValue() {
    let otp = '';
    $('.otp-input').each(function() {
      otp += $(this).val();
    });
    $('#otp-code').val(otp);
    sessionStorage.setItem('otpValue', otp);
  }

  // Start countdown timer
  function startCountdown() {
    clearInterval(countdownInterval);
    updateTimer();

    countdownInterval = setInterval(function() {
      timeLeft--;
      updateTimer();

      if (timeLeft <= 0) {
        clearInterval(countdownInterval);
        $('#countdown').addClass('hidden');
        $('#resend-otp').removeClass('hidden');
        sessionStorage.removeItem('expiresAt');
      }
    }, 1000);
  }

  // Update countdown timer display
  function updateTimer() {
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    $('#timer').text(`${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`);
  }

  // Restore state saat page load
  restoreState();
});

</script>

</body>
</html>