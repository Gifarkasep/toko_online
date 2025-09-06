<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CheckoutContoller extends Controller
{
    //
    public function process(Request $request){
        $data = $request->all();

        $transaction = Transaction::create([
            'user_id' => Auth::user()->id,
            
        ]);
    }
}
