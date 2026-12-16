<x-layout :titre="$produit['nom']">
 <h1>{{ $produit['nom'] }}</h1>
 <p class="fs-4">{{ number_format($produit['prix'], 2, ',', ' ') }} €</p>
 <a href="{{ route('produits.index') }}">← Retour au catalogue</a>
</x-layout>