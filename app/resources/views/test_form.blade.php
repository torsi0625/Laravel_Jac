<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Form</title>
</head>
<body>
    <h1>Invia un testo</h1>

    @if(session('message'))
        <p style="color: green;">{{ session('message') }}</p>
    @endif

    <form action="/test_form" method="POST">
        @csrf
        <label for="input_text">Testo:</label>
        <input type="text" id="input_text" name="input_text" required>
        <button type="submit">Invia</button>
    </form>
</body>
</html>
