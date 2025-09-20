<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Services\ItemService;

class UserController extends Controller
{
protected $sanitizer;

public function __construct(ItemService $sanitizer)
{
$this->sanitizer = $sanitizer;
}

public function index()
{
$admin = User::select('id', 'username', 'fullname', 'email', 'telephone', 'profile_photo', 'language', 'timezone')->first();

if (!$admin) {
return response()->json(['message' => 'Admin user not found'], 404);
}

// Escape semua output string
foreach ($admin->getAttributes() as $key => $value) {
if (is_string($value)) {
$admin->$key = $this->sanitizer->escapeOutput($value);
}
}

return view('account', [
'title' => 'Akun Pengguna',
'meta_robots' => 'noindex,nofollow',
'data' => $admin
]);
}

public function store(Request $request)
{
$validator = Validator::make($request->all(), [
'username'      => 'required|string|min:1|max:10|unique:users',
'fullname'      => 'required|string|min:1|max:30',
'email'         => 'required|email|max:254|unique:users',
'telephone'     => 'required|string|min:9|max:13',
'password'      => 'required|string|min:6|max:30',
'profile_photo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
]);

if ($validator->fails()) {
return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
}

$data = $request->only(['username', 'fullname', 'email', 'telephone', 'password']);

// Sanitasi semua input string kecuali password
foreach ($data as $key => $value) {
if ($key !== 'password' && is_string($value)) {
$data[$key] = $this->sanitizer->sanitizeInput($value);
}
}

$data['password'] = Hash::make($data['password']);

if ($request->hasFile('profile_photo')) {
$file = $request->file('profile_photo');
$filename = time() . '_' . $file->getClientOriginalName();
$file->move(public_path('uploads/profile_photos'), $filename);
$data['profile_photo'] = 'uploads/profile_photos/' . $filename;
}

$user = User::create($data);

// Escape semua output string
foreach ($user->getAttributes() as $key => $value) {
if (is_string($value)) {
$user->$key = $this->sanitizer->escapeOutput($value);
}
}

return response()->json([
'message' => 'User created successfully',
'data' => $user->makeHidden(['password', 'remember_token']),
], 201);
}

public function show($id)
{
$user = User::find($id);

if (!$user) {
return response()->json(['message' => 'User not found'], 404);
}

// Escape semua string field
foreach ($user->getAttributes() as $key => $value) {
if (is_string($value)) {
$user->$key = $this->sanitizer->escapeOutput($value);
}
}

return response()->json([
'message' => 'User fetched successfully',
'data' => $user->makeHidden(['password', 'remember_token']),
]);
}

public function update(Request $request, $id)
{
$user = User::find($id);

if (!$user) {
return response()->json(['message' => 'User not found'], 404);
}

$validator = Validator::make($request->all(), [
'username'         => 'sometimes|required|string|min:1|max:10|unique:users,username,' . $id,
'fullname'         => 'sometimes|required|string|min:1|max:30',
'email'            => 'sometimes|required|email|max:254|unique:users,email,' . $id,
'telephone'        => 'sometimes|required|string|min:9|max:13',
'profile_photo'    => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
'language'         => 'sometimes|required|in:id,en',
'timezone'         => 'sometimes|required|in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura',
'current_password' => 'required_with:new_password,confirm_password|string',
'new_password'     => 'required_with:current_password,confirm_password|string|min:6|max:30',
'confirm_password' => 'required_with:current_password,new_password|same:new_password',
]);

if ($validator->fails()) {
return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
}

$input = $request->only([
'username',
'fullname',
'email',
'telephone',
'language',
'timezone',
]);

// Sanitasi semua input string (kecuali password dan profile_photo)
foreach ($input as $key => $value) {
if (is_string($value)) {
$input[$key] = $this->sanitizer->sanitizeInput($value);
}
}

// Password update
if ($request->filled('current_password') && $request->filled('new_password')) {
if (!Hash::check($request->current_password, $user->password)) {
return response()->json(['message' => 'Current password is incorrect.'], 400);
}
$input['password'] = Hash::make($request->new_password);
}

// Profile photo update
if ($request->hasFile('profile_photo')) {
if ($user->profile_photo) {
$oldPath = str_replace('/storage/', '', $user->profile_photo);
Storage::disk('public')->delete($oldPath);
}

$file = $request->file('profile_photo');
$filename = time() . '_' . $file->getClientOriginalName();
$path = $file->storeAs('profile_photos', $filename, 'public');

$input['profile_photo'] = '/storage/' . $path;
}

$user->update($input);

// Escape semua output string
foreach ($user->getAttributes() as $key => $value) {
if (is_string($value)) {
$user->$key = $this->sanitizer->escapeOutput($value);
}
}

return response()->json([
'message' => 'User updated successfully',
'data' => $user->makeHidden(['password', 'remember_token']),
]);
}
}
