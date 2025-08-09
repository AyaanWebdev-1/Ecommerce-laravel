<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {


        $carts=$request->cartItems;
        // foreach($carts as $cart)
        // {
             // dd($cart['name']);
        // }
        // dd($carts);
        return view('cart',['carts'=>$carts]);
    }

}
