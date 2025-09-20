<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{

public function login(Request $request) {
$validator = Validator::make($request->all(), [
'login'    => 'required', // email atau telepon
'password' => 'required',
]);

if ($validator->fails()) {
return response()->json([
'status'  => false,
'message' => 'Validasi gagal',
'errors'  => $validator->errors(),
], 422);
}

$login = $request->login;

// Cari user berdasarkan email atau telepon
$user = User::where('email', $login)
->orWhere('telephone', $login)
->first();

if (!$user || !Hash::check($request->password, $user->password)) {
return response()->json([
'status'  => false,
'message' => 'Login gagal. Cek kembali email/telepon dan password Anda.',
], 401);
}

// Login dengan Auth (session)
Auth::login($user);
$request->session()->regenerate();
return response()->json([
'status' => true,
'message' => 'Login berhasil',
'user' => $user,

]);
} 

public function checkLoginSession()
{
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('auth.login', [
        'title' => 'Login Dashboard',
        'meta_robots' => 'noindex,nofollow'
    ]);
}


public function logout(Request $request){
	Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return response()->json([
        'success' => true,
        'message' => 'Logout berhasil.'
    ]);

}
    
}