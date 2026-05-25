<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Saluto Dinamico</title>
    <style>
        body{background-color: black;color: white;}
    </style>
</head>

<body>
    <h1>Ciao {{ $utente }}</h1>
    <div>Oggi e' {{ $data }} </div>
    <div>Sono le {{ $ora }} </div>
    <ul>
    @foreach($giorni_settimana as $giorno)
        <li>{{ $giorno }}</li>
    @endforeach
    </ul>
    <a href="/">Vai a pagina statica</a>
    
</body>
</html>