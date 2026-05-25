<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Dati Studente</title>
    <style>
        body {
            background-color: #f9fafb;
            color: #111827;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 24px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            border-radius: 12px;
        }
        h1 {
            margin-top: 0;
            color: #111827;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 16px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 14px 12px;
            text-align: left;
        }
        th {
            background: #f3f4f6;
            color: #374151;
            font-weight: 600;
        }
        td {
            color: #1f2937;
        }
        .actions {
            margin-top: 22px;
        }
        .link-button {
            display: inline-block;
            padding: 10px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.2s ease;
        }
        .link-button:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Dettagli Studente</h1>

        <table>
            <tbody>
                <tr>
                    <th>Matricola</th>
                    <td>{{ $matricola }}</td>
                </tr>
                <tr>
                    <th>Nome</th>
                    <td>{{ $nome }}</td>
                </tr>
                <tr>
                    <th>Cognome</th>
                    <td>{{ $cognome }}</td>
                </tr>
                <tr>
                    <th>Data di nascita</th>
                    <td>{{ $data_nascita }}</td>
                </tr>
            </tbody>
        </table>

        <div class="actions">
            <a href="{{ url('/studenti') }}" class="link-button">Torna alla lista studenti</a>
        </div>
    </div>
</body>
</html>