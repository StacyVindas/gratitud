<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function agregar(Request $request)
    {
        $id = (int) $request->input('id');
        $token = (string) $request->input('token');

        $tokenValido = hash_hmac('sha1', $id, config('app.key'));

        if (!hash_equals($tokenValido, $token)) {
            return response()->json(['ok' => false], 403);
        }

        $carrito = $request->session()->get('carrito.productos', []);

        // si quieres sumar cantidad:
        if (isset($carrito[$id])) {
            $carrito[$id] = (int)$carrito[$id] + 1;
        } else {
            $carrito[$id] = 1;
        }

        $request->session()->put('carrito.productos', $carrito);

        return response()->json([
            'ok' => true,
            'numero' => count($carrito),
        ]);
    }
}