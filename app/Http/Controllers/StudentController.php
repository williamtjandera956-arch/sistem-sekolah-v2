<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    //menampilkan list student
    public function index()
    {
        return "Menampilkan halaman daftar student";
    }

    public function create()
    {
        return "Menampilkan halaman tambah student";
    }

}
