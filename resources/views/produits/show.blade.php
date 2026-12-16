<x-layout :titre="$produit->nom">
    <h1>{{ $produit->nom }}</h1>
    <p class="fs-4">{{ number_format($produit->prix, 2, ',', ' ') }} €</p>
    <p>{{ $produit->description }}</p>
    <p>Stock : {{ $produit->stock }}</p>
    <a href="{{ route('produits.index') }}">← Retour au catalogue</a>
</x-layout>