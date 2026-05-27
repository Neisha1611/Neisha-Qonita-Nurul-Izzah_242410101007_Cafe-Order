<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CafeController extends Controller
{
    public $menus = [
        [
            'name' => 'Caramel Latte',
            'price' => 28000,
            'image' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c'
        ],
        [
            'name' => 'Americano',
            'price' => 22000,
            'image' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93'
        ],
        [
            'name' => 'Matcha Cream',
            'price' => 30000,
            'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085'
        ],
        [
            'name' => 'Chocolate Croffle',
            'price' => 26000,
            'image' => 'https://images.unsplash.com/photo-1527169402691-feff5539e52c'
        ]
    ];

    public function index()
    {
        return view('cafe', [
            'menus' => $this->menus
        ]);
    }

    public function admin()
    {
        if(!session('admin')){
            return redirect('/');
        }

        return view('admin', [
            'menus' => $this->menus
        ]);
    }

    public function addCart(Request $request)
    {
        return response()->json([
            'name' => $request->name,
            'price' => $request->price
        ]);
    }

    public function addMenu(Request $request)
    {
        return response()->json([
            'name' => $request->name,
            'price' => $request->price
        ]);
    }

    public function checkout()
    {
        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat!'
        ]);
    }
}