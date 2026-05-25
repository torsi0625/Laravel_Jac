<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dati Professore</title>
</head>
<body>
    <h1>Dati Professore</h1>

    <p><strong>Matricola:</strong> {{ $matricola }}</p>
    <p><strong>Nome:</strong> {{ $nome }}</p>
    <p><strong>Cognome:</strong> {{ $cognome }}</p>
    <p><strong>Materia:</strong> {{ $materia }}</p>
    <p><strong>Data di nascita:</strong> {{ $data_nascita }}</p>

    <a href="{{ url('/professori') }}">Torna all'elenco professori</a>
</body>
</html>
