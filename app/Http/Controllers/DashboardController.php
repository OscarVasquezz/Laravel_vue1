<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class DashboardController extends Controller
{
    /**
     * Devuelve los productos del tenant actual.
     */
    public function index()
    {
        $productos = Producto::all(); // Se conecta al tenant detectado por middleware
        return response()->json($productos);
    }
}
