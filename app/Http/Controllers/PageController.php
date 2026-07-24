<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    
   public function index()
    {
        return "selamat datang di Laravel"; 
    }

    public function about()
    {
        return "Nama : Ardhan // 303 gk pke hati<br>
                NIM : 28596
                Kelas : XI-RPLA";
    }

    public function articles (Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
