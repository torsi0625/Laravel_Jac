<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifica Studente</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
        input:focus {
            outline: none;
            border-color: #2196F3;
            box-shadow: 0 0 5px rgba(33, 150, 243, 0.3);
        }
        input:disabled {
            background-color: #f0f0f0;
            color: #666;
            cursor: not-allowed;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        button, a {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        .btn-submit {
            background-color: #2196F3;
            color: white;
        }
        .btn-submit:hover {
            background-color: #0b7dda;
        }
        .btn-cancel {
            background-color: #f44336;
            color: white;
        }
        .btn-cancel:hover {
            background-color: #da190b;
        }
        .error-message {
            color: #d32f2f;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #ffebee;
            border-left: 4px solid #d32f2f;
            border-radius: 4px;
        }
        .success-message {
            color: #388e3c;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #e8f5e9;
            border-left: 4px solid #388e3c;
            border-radius: 4px;
        }
        .error-list {
            list-style-position: inside;
            margin: 0;
            padding: 0;
        }
        .error-list li {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Modifica Studente</h1>

        @if ($errors->any())
            <div class="error-message">
                <strong>Errore nella validazione:</strong>
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="error-message">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/modifica_studente/' . $studente->matricola) }}">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="matricola">Matricola (non modificabile)</label>
                <input type="text" id="matricola" name="matricola" value="{{ $studente->matricola }}" disabled>
            </div>

            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" value="{{ old('nome', $studente->nome) }}" required>
            </div>

            <div class="form-group">
                <label for="cognome">Cognome *</label>
                <input type="text" id="cognome" name="cognome" value="{{ old('cognome', $studente->cognome) }}" required>
            </div>

            <div class="form-group">
                <label for="data_nascita">Data di Nascita *</label>
                <input type="date" id="data_nascita" name="data_nascita" value="{{ old('data_nascita', $studente->data_nascita) }}" required>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-submit">Salva Modifiche</button>
                <a href="{{ url('/studenti') }}" class="btn-cancel">Annulla</a>
            </div>
        </form>
    </div>
</body>
</html>
