<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Enregistrer un colis</h1>

    <form action="{{ url('/register') }}" method="post">
        @csrf
        <label for="adress_dep">Adresse de départ :</label>
        <input type="text" name="adress_dep" placeholder="1 rue des papillons"><br/>

        <label for="adress_arr">Adresse d'arrivée :</label>
        <input type="text" name="adress_arr" placeholder="22 rue des oiseaux"><br/>

        <label for="destination">Poids du colis (en gramme) :</label>
        <input type="number" name="weight" placeholder="20"><br/>

        <button type="submit">Envoyer</button>
    </form>

    @if (isset($message))
        <p>{{ $message }}</p>
    @endif

     <a href="{{ url('/') }}">Retour</a>
</body>
</html>