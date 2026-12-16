<x-layout titre="Catalogue">
    <h1 class="mb-4">Catalogue</h1>
    <div class="row">
        @foreach ($produits as $produit)
            <div class="col-md-4 mb-3">
                <div class="card"><div class="card-body">
                    <h5 class="card-title">{{ $produit->nom }}</h5>
                    <p class="card-text">{{ number_format($produit->prix, 2, ',', ' ') }} €</p>
                    <a href="{{ route('produits.show', $produit) }}" class="btn btn-primary">Voir</a>
                </div></div>
            </div>
        @endforeach
    </div>
</x-layout>