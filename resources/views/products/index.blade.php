@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Alle Produkte</h2>
    </div>
    <div class="card-body">
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Kategorie</th>
                        <th>Preis</th>
                        <th>Lagerbestand</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>#{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category }}</td>
                        <td>{{ number_format($product->price, 2) }} €</td>
                        <td>{{ $product->stock }} Stk</td>
                        <td class="actions">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-info">Detail</a>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Produkt wirklich löschen?')">Löschen</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($products->isEmpty())
            <div style="text-align: center; padding: 2rem; color: #999;">
                Keine Produkte vorhanden.
            </div>
        @endif
        
    </div>
</div>
@endsection