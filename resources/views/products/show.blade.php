@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Produktdetails #{{ $product->id }}</h2>
    </div>
    <div class="card-body">
        
        <div class="detail-card">
            <div class="detail-row">
                <div class="detail-label">Name:</div>
                <div class="detail-value">{{ $product->name }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Kategorie:</div>
                <div class="detail-value">{{ $product->category }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Beschreibung:</div>
                <div class="detail-value">{{ $product->description ?: 'Keine Beschreibung' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Preis:</div>
                <div class="detail-value">{{ number_format($product->price, 2) }} €</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Lagerbestand:</div>
                <div class="detail-value">{{ $product->stock }} Stück</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Erstellt am:</div>
                <div class="detail-value">{{ $product->created_at->format('d.m.Y H:i') }}</div>
            </div>
        </div>
        
        <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 1.5rem;">
            <a href="{{ route('products.index') }}" class="btn btn-primary">Zurück zur Liste</a>
            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Bearbeiten</a>
        </div>
        
    </div>
</div>
@endsection