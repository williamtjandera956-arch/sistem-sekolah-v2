<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherController extends Controller
{

    public function index()
    {
        return "Menampilkan halaman daftar teacher";
    }

    public function create()
    {
        return "Menampilkan halaman tambah teacher";
    }
    public function store(Request $request)
    {
        return "Melakukan penambahan data teacher";
    }

    public function show(string $id)
    {
        return "Menampilkan teacher dengan ID: {$id}";
    }

    public function edit(string $id)
    {
        return "Menampilkan halaman edit teacher dengan ID: {$id}";
    }

    public function update(Request $request, string $id)
    {
        return "Melakukan perubahan data teacher dengan ID: {$id}";
    }

    public function destroy(string $id)
    {
        return "Menghapus data teacher dengan ID: {$id}";
    }
}
