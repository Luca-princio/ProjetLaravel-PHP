<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Suivi d'un colis</h1>

    <form action="{{ url('/tracking') }}" method="post">
        @csrf
        <input type="text" name="tracking_number" placeholder="Numéro de suivi">
        <button type="submit">Recherche</button>
    </form>

    @if (isset($colis))
        <h2>Détails du colis</h2>
        <p>Adresse de départ : {{ $colis->adress_dep }}</p>
        <p>Adresse d'arrivée : {{ $colis->adress_arr }}</p>
        <p>Poids : {{ $colis->weight }} grammes</p>
        <p>Statut : {{ $colis->status }}</p>
    @endif
    <a href="{{ url('/') }}">Retour</a>
</body>
</html>