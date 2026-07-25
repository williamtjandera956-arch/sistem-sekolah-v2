<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    //menampilkan halaman daftar siswa
    public function index()
    {
        return "Menampilkan halaman daftar student";
    }

    // menampilkan halaman tambah student
    public function create()
    {
        return "Menampilkan halaman tambah student";
    }

    // menambahkan pennambahan data siswa
    public function store(Request $request)
    {
        return "Melakukan penambahan data student";
    }
    public function show(string $id)
    {
        return "Menampilkan student dengan ID: {$id}";
    }

    public function edit(string $id)
    {
        return "Menampilkan halaman edit student dengan ID: {$id}";
    }

    public function update(Request $request, string $id)
    {
        return "Melakukan perubahan data student dengan ID: {$id}";
    }

    public function destroy(string $id)
    {
        return "Menghapus data student dengan ID: {$id}";
    }
}
