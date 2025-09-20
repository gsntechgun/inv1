<?php
// app/Http/Controllers/PasswordResetOtpController.php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PasswordResetOtp;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PasswordResetOtpController extends Controller
{
public function checkLoginSession()
{
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('auth.reset_password', [
        'title' => 'Reset password',
        'meta_robots' => 'noindex,nofollow'
    ]);
}
	
	
public function requestOtp(Request $request)
{
$request->validate([
'phone' => 'required',
]);

$userExists = User::where('telephone', $request->phone)->exists();
if (!$userExists) {
return response()->json([
'success' => false,
'message' => 'Nomor telepon tidak terdaftar'
], 404);
}

$otp = rand(100000, 999999);

$rawPhone = $request->phone;
if (substr($rawPhone, 0, 1) === '0') {
$formattedPhone = '62' . substr($rawPhone, 1);
} else {
$formattedPhone = $rawPhone;
}

$existingOtp = PasswordResetOtp::where('phone', $request->phone)
->where('used', false)
->where('expires_at', '>', Carbon::now())
->first();

if ($existingOtp) {
    return response()->json([
        'success' => false,
        'message' => 'Masih ada OTP aktif, silakan gunakan OTP yang sudah dikirim',
        'expires_at' => $existingOtp->expires_at->timestamp 
    ], 429);
}


// Hapus OTP yang sudah expired (jika ada)
PasswordResetOtp::where('phone', $request->phone)
->where('expires_at', '<=', Carbon::now())
->delete();

$maxRetries = 3;
$attempt = 0;
$success = false;

while ($attempt < $maxRetries && !$success) {
$response = Http::withHeaders([
'x-api-key' => 'mysecretapikey123', // isi API key kamu
'Content-Type' => 'application/json',
])->post('https://otpwa.gundowijoyo.my.id/send', [
'number' => $formattedPhone,
'message' => "Kode OTP Anda: $otp (berlaku 2 menit)",
]);

$body = $response->json();

/*if (isset($body['status']) && strtolower($body['status']) === 'sukses') {
$success = true;

PasswordResetOtp::create([
'phone' => $request->phone,
'otp' => $otp,
'used' => false,
'expires_at' => Carbon::now()->addMinutes(2), // expired 2 menit
]);

return response()->json([
'success' => true,
'message' => 'OTP telah dikirim ke WhatsApp'
]);
}*/
if (isset($body['status']) && strtolower($body['status']) === 'sukses') {
    $success = true;

    $expiresAt = Carbon::now()->addMinutes(2);

    PasswordResetOtp::create([
        'phone' => $request->phone,
        'otp' => $otp,
        'used' => false,
        'expires_at' => $expiresAt,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'OTP telah dikirim ke WhatsApp',
        'expires_at' => $expiresAt->timestamp   ]);
}


$attempt++;
sleep(1);
}

return response()->json([
'success' => false,
'message' => 'Gagal mengirim OTP. Silakan coba lagi nanti.'
], 500);
}

public function verifyOtp(Request $request)
{
$request->validate([
'phone' => 'required',
'otp' => 'required|digits:6',
]);

$record = PasswordResetOtp::where('phone', $request->phone)
->where('otp', $request->otp)
->where('used', false)
->latest()
->first();

if (!$record) {
return response()->json(['success' => false, 'message' => 'OTP salah atau sudah digunakan'], 400);
}

if (Carbon::now()->gt($record->expires_at)) {
return response()->json(['success' => false, 'message' => 'OTP kadaluarsa'], 400);
}

$record->used = true;
$record->save();

return response()->json([
'success' => true,
'message' => 'OTP valid, silakan reset password'
]);
}

public function resetPassword(Request $request)
{
$request->validate([
'phone' => 'required|exists:users,telephone',
'password' => 'required|min:6|confirmed',
]);

// Cek OTP yang valid dan sudah digunakan (used=1) untuk nomor ini
$validOtpExists = PasswordResetOtp::where('phone', $request->phone)
    ->where('used', true)
    ->where('expires_at', '>', Carbon::now())
    ->exists();


if (!$validOtpExists) {
$user = User::where('telephone', $request->phone)->first();
$user->password = Hash::make($request->password);
$user->save();

PasswordResetOtp::where('phone', $request->phone)->delete();

return response()->json([
'success' => true,
'message' => 'Password berhasil diubah'
]);
}

}

}