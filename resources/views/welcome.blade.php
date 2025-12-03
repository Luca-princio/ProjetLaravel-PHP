<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Postal Vente</h1>
    <img src="/images/colis.png" width="200" alt="image de colis">
    <p>Bienvenue chez Postal Vente. Le leader du colis à Madagascar</p>

    @if ($nbcolis > 0)
       <p>Nous avons actuellement {{$nbcolis}} colis en stock</p>
       @else
          <p>Nous sommes en rupture de stock</p>
          @endif

          <a href="{{ url('/register') }}">Enregistrer un nouveau colis</a>
          <a href="{{ url('/tracking') }}">Suivre un colis</a>
</body>
</html>