<?php
// app/Http/Controllers/CategoryController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;
use App\Services\ItemService; // atau ganti nama jika kamu buat service sanitasi umum

class CategoryController extends Controller
{
    protected $sanitizer;

    public function __construct(ItemService $sanitizer)
    {
        $this->sanitizer = $sanitizer;
    }

    public function index()
    {
        $categories = Category::latest()->get();

        // Escape semua name kategori sebelum return JSON
        $categories->transform(function ($category) {
            $category->name = $this->sanitizer->escapeOutput($category->name);
            return $category;
        });

        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:1|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Sanitasi input name sebelum disimpan
        $cleanName = $this->sanitizer->sanitizeInput($request->name);

        $category = Category::create([
            'name' => $cleanName
        ]);

        // Escape output sebelum response
        $category->name = $this->sanitizer->escapeOutput($category->name);

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan',
            'data' => $category
        ]);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:1|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Sanitasi input name
        $cleanName = $this->sanitizer->sanitizeInput($request->name);

        $category->update(['name' => $cleanName]);

        // Escape output sebelum response
        $category->name = $this->sanitizer->escapeOutput($category->name);

        return response()->json([
            'message' => 'Kategori berhasil diperbarui',
            'data' => $category
        ]);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus']);
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);

        // Escape output sebelum response
        $category->name = $this->sanitizer->escapeOutput($category->name);

        return response()->json($category);
    }
}
