<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function json(Request $request)
    {
        $buscar = $request->buscar;

        $productos = Product::query()
            ->when($buscar, function ($query) use ($buscar) {
                $query->where('name', 'like', "%{$buscar}%");
            })
            ->where('is_active', 1)
            ->get();

        return response()->json($productos);
    }

    public function create()
    {
        return view('productos.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $rutaImagen = $request->file('image')->store('products', 'public');

    Product::create([
        'name' => $request->name,
        'description' => $request->description ?? '',
        'price' => $request->price,
        'stock' => $request->stock,
        'image_url' => $rutaImagen,
        'is_active' => 1,
        'category_id' => 1,
    ]);

    return redirect('/productos');
}
}
