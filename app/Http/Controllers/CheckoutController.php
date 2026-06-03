<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function storeAddress(Request $request)
    {
        $request->validate([
            'street' => 'required|string',
            'number' => 'required|string',
            'colony' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zip_code' => 'required|string',
            'country' => 'nullable|string',
            'phone' => 'nullable|string',
        ]);

        $address = Auth::user()->addresses()->create($request->all());
        return response()->json(['success' => true, 'address' => $address]);
    }

    public function storeCard(Request $request)
    {
        $request->validate([
            'card_holder' => 'required|string',
            'card_number' => 'required|string|size:16',
            'expiry_month' => 'required|string|size:2',
            'expiry_year' => 'required|string|size:4',
            'cvv' => 'required|string|size:3',
        ]);

        $maskedNumber = '**** **** **** ' . substr($request->card_number, -4);
        $card = Auth::user()->creditCards()->create([
            'card_holder' => $request->card_holder,
            'card_number' => $maskedNumber,
            'expiry_month' => $request->expiry_month,
            'expiry_year' => $request->expiry_year,
            'cvv' => $request->cvv,
        ]);
        return response()->json(['success' => true, 'card' => $card]);
    }
}