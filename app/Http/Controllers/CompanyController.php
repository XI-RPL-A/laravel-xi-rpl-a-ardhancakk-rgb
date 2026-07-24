<?php

namespace App\Http\Controllers;

class CompanyController extends Controller
{
    // HOME
    public function home()
    {
        return "Halaman Home Company Profile";
    }


    // PRODUCTS (PREFIX)
    public function product($category)
    {
        return "Product : " . $category;
    }


    // NEWS (PARAMETER)
    public function news($judul)
    {
        return "Judul Berita : " . $judul;
    }


    // PROGRAM (PREFIX)
    public function program($nama)
    {
        return "Program : " . $nama;
    }


    // ABOUT US
    public function about()
    {
        return "Halaman About Us";
    }
}