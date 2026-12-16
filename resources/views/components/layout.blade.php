<!DOCTYPE html>
<html lang="fr">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>{{ $titre ?? 'Boutique' }}</title>
 <link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
 <nav class="navbar navbar-dark bg-dark mb-4">
 <div class="container">
 <a class="navbar-brand" href="/">Boutique</a>
 <a class="nav-link text-white" href="{{ route('produits.index') }}">Produits</a>
 <a class="nav-link text-white" href="{{ route('contact') }}">Contact</a>
 </div>
 </nav>
 <main class="container">
 {{ $slot }}
 </main>
</body>
</html>
