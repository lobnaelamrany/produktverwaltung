<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Alle Produkte anzeigen
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Formular zum Erstellen anzeigen
    public function create()
    {
        return view('products.create');
    }

    // Neues Produkt speichern
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|max:50'
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Produkt erfolgreich erstellt');
    }

    // Einzelnes Produkt anzeigen
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    // Formular zum Bearbeiten anzeigen
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Produkt aktualisieren
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|max:50'
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Produkt erfolgreich aktualisiert');
    }

    // Produkt löschen
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produkt erfolgreich gelöscht');
    }
}