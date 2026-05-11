@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Produkt bearbeiten #{{ $product->id }}</h2>
    </div>
    <div class="card-body">
        
        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Produktname -->
            <div class="form-group">
                <label>Produktname</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}"
                    class="{{ $errors->has('name') ? 'error-input' : '' }}">
                @error('name')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Kategorie -->
            <div class="form-group">
                <label>Kategorie</label>
                <input type="text" name="category" value="{{ old('category', $product->category) }}"
                    class="{{ $errors->has('category') ? 'error-input' : '' }}">
                @error('category')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Beschreibung -->
            <div class="form-group">
                <label>Beschreibung</label>
                <textarea name="description" rows="4"
                    class="{{ $errors->has('description') ? 'error-input' : '' }}">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Preis -->
            <div class="form-group">
                <label>Preis (€)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                    class="{{ $errors->has('price') ? 'error-input' : '' }}">
                @error('price')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Lagerbestand -->
            <div class="form-group">
                <label>Lagerbestand</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                    class="{{ $errors->has('stock') ? 'error-input' : '' }}">
                @error('stock')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Buttons -->
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('products.index') }}" class="btn btn-outline">Abbrechen</a>
                <button type="submit" class="btn btn-success">Aktualisieren</button>
            </div>
        </form>
        
    </div>
</div>
@endsection