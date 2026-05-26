<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Elenco Professori</title>
    <style>
        body {
            margin: 0;
            padding: 20px 20px 20px 240px;
            font-family: Arial, sans-serif;
        }
        .side-menu {
            position: fixed;
            top: 0;
            left: 0;
            width: 200px;
            height: 100%;
            background: #fff;
            box-shadow: 2px 0 8px rgba(0,0,0,0.15);
            box-sizing: border-box;
            padding: 20px;
            z-index: 900;
        }
        .side-menu h2 {
            margin: 0 0 18px;
            font-size: 22px;
            font-weight: bold;
            text-transform: lowercase;
        }
        .side-menu a {
            display: block;
            padding: 10px 12px;
            margin-bottom: 8px;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s, color 0.3s;
        }
        .side-menu a:hover,
        .side-menu a.active {
            background-color: #2196F3;
            color: #fff;
        }
        .button-container {
            margin-bottom: 20px;
        }
        .btn-add {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s;
        }
        .btn-add:hover {
            background-color: #45a049;
        }
        .search-container {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        .search-input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .search-input:focus {
            outline: none;
            border-color: #2196F3;
            box-shadow: 0 0 5px rgba(33, 150, 243, 0.3);
        }
        .btn-search {
            padding: 10px 20px;
            background-color: #2196F3;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn-search:hover {
            background-color: #0b7dda;
        }
        .btn-reset {
            padding: 10px 20px;
            background-color: #666;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }
        .btn-reset:hover {
            background-color: #555;
        }
        .action-links {
            display: flex;
            gap: 10px;
        }
        .action-link {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            display: inline-block;
            border: 1px solid #ccc;
            transition: all 0.3s;
            cursor: pointer;
        }
        .action-link.view {
            background-color: #2196F3;
            color: white;
            border-color: #2196F3;
        }
        .action-link.view:hover {
            background-color: #0b7dda;
        }
        .action-link.edit {
            background-color: #FF9800;
            color: white;
            border-color: #FF9800;
        }
        .action-link.edit:hover {
            background-color: #e68900;
        }
        .action-link.delete {
            background-color: #e53935;
            color: white;
            border-color: #e53935;
        }
        .action-link.delete:hover {
            background-color: #c62828;
        }
        .sort-toggle {
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 12px;
            margin-left: 6px;
            padding: 2px 4px;
        }
        .sort-toggle .sort-arrow {
            font-size: 12px;
            color: #666;
        }
        .sort-toggle.active .sort-arrow {
            color: #2196F3;
            font-weight: bold;
        }
        .pagination-container {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }
        .pagination {
            display: flex;
            flex-wrap: nowrap;
            list-style: none;
            padding-left: 0;
            margin: 0;
            gap: 8px;
        }
        .pagination li {
            display: inline-block;
        }
        .pagination li a,
        .pagination li span {
            display: inline-block;
            min-width: 36px;
            padding: 8px 12px;
            border-radius: 4px;
            border: 1px solid #ddd;
            color: #2196F3;
            text-decoration: none;
            background-color: #fff;
        }
        .pagination li a:hover {
            background-color: #f0f8ff;
        }
        .pagination li.active span {
            background-color: #2196F3;
            color: white;
            border-color: #2196F3;
        }
        .pagination li.disabled span {
            color: #999;
            border-color: #eee;
            background-color: #fbfbfb;
        }
        .table-loader {
            display: none;
            text-align: center;
            padding: 20px 0;
        }
        .table-spinner {
            width: 36px;
            height: 36px;
            border: 4px solid #eee;
            border-top-color: #2196F3;
            border-radius: 50%;
            display: inline-block;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .sidebar-content {
            position: relative;
        }
        .sidebar-loader {
            display: none;
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }
        .sidebar-loader .table-spinner {
            width: 40px;
            height: 40px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f4f4f4;
        }
        #edit-sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: 0;
            height: 100%;
            background: #fff;
            box-shadow: -2px 0 8px rgba(0,0,0,0.15);
            overflow: auto;
            transition: width 0.25s ease, transform 0.25s ease;
            z-index: 1000;
        }
        #edit-sidebar.open {
            width: 33%;
            min-width: 320px;
        }
        .sidebar-content {
            padding: 20px;
        }
        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .sidebar-close {
            background: transparent;
            border: none;
            font-size: 18px;
            cursor: pointer;
        }
        .sidebar-form label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        .sidebar-form input {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
            box-sizing: border-box;
        }
        .sidebar-actions {
            margin-top: 16px;
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }
        .btn-save {
            background: #2196F3;
            color: #fff;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
        }
        .btn-cancel-sidebar {
            background: #eee;
            color: #333;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
        }
        .field-error {
            color: #c00;
            font-size: 13px;
            display: none;
            margin-top: 6px;
        }
    </style>
</head>
<body>
    @include('partials.side-menu')

    <h1>Elenco Professori</h1>

    <div class="button-container">
        <button id="open-add-button" class="btn-add">+ Aggiungi Professore</button>
    </div>

    <div class="search-container">
        <form id="search-professori-form" method="GET" action="{{ url('/professori') }}" style="display: flex; gap: 10px; flex: 1;">
            <input type="text" name="ricerca" class="search-input" placeholder="Cerca per matricola, nome, cognome o materia..." value="{{ $ricerca ?? '' }}">
            <button type="submit" id="search-professori-button" class="btn-search">Cerca</button>
            @if(isset($ricerca) && $ricerca)
                <a href="{{ url('/professori') }}" class="btn-reset">Azzera</a>
            @endif
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Matricola <button class="sort-toggle" data-field="matricola" aria-label="Ordina"> <span class="sort-arrow">⇵</span></button></th>
                <th>Nome <button class="sort-toggle" data-field="nome" aria-label="Ordina"> <span class="sort-arrow">⇵</span></button></th>
                <th>Cognome <button class="sort-toggle" data-field="cognome" aria-label="Ordina"> <span class="sort-arrow">⇵</span></button></th>
                <th>Materia <button class="sort-toggle" data-field="materia" aria-label="Ordina"> <span class="sort-arrow">⇵</span></button></th>
                <th>Data di nascita <button class="sort-toggle" data-field="data_nascita" aria-label="Ordina"> <span class="sort-arrow">⇵</span></button></th>
                <th>Dettagli</th>
            </tr>
        </thead>
        <tbody id="loader-tbody">
            <tr>
                <td colspan="6" style="text-align:center;padding:12px;">
                    <div id="table-loader" class="table-loader" aria-hidden="true">
                        <div class="table-spinner" role="status" aria-label="Caricamento"></div>
                    </div>
                </td>
            </tr>
        </tbody>
        <tbody id="data-tbody">
            <!-- righe caricate via AJAX -->
        </tbody>
    </table>

    <div class="pagination-container">
        <!-- paginazione caricata via AJAX -->
    </div>

    <!-- Edit sidebar -->
    <aside id="edit-sidebar" aria-hidden="true">
        <div class="sidebar-content">
            <div class="sidebar-header">
                <h2>Modifica Professore</h2>
                <button class="sidebar-close" id="sidebar-close">✕</button>
            </div>

            <div id="sidebar-loader" class="sidebar-loader" aria-hidden="true">
                <div class="table-spinner" role="status" aria-label="Caricamento"></div>
            </div>

            <form id="edit-professore-form" class="sidebar-form">
                    <div id="matricola-group">
                        <label for="edit-matricola">Matricola</label>
                        <input id="edit-matricola" name="matricola" readonly />
                        <span id="matricola-note" style="display:none;color:#c00;font-size:13px;margin-top:6px;">La matricola non è modificabile.</span>
                    </div>

                <label for="edit-nome">Nome</label>
                <input id="edit-nome" name="nome" />
                <div id="error-nome" class="field-error">Il nome è obbligatorio.</div>

                <label for="edit-cognome">Cognome</label>
                <input id="edit-cognome" name="cognome" />
                <div id="error-cognome" class="field-error">Il cognome è obbligatorio.</div>

                <label for="edit-materia">Materia</label>
                <input id="edit-materia" name="materia" />
                <div id="error-materia" class="field-error">La materia è obbligatoria.</div>

                <label for="edit-data_nascita">Data di nascita</label>
                <input id="edit-data_nascita" name="data_nascita" type="date" />
                <div id="error-data_nascita" class="field-error">La data di nascita è obbligatoria.</div>

                <div class="sidebar-actions">
                    <button type="button" class="btn-cancel-sidebar" id="sidebar-cancel">Annulla</button>
                    <button type="submit" class="btn-save" id="sidebar-save">Salva</button>
                </div>
            </form>
        </div>
    </aside>

    <!-- Confirm delete modal -->
    <div id="confirm-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:2000; align-items:center; justify-content:center;"> 
        <div style="background:#fff; padding:18px; border-radius:6px; width:320px; max-width:90%; text-align:left;">
            <h3 style="margin-top:0;">Conferma eliminazione</h3>
            <p id="confirm-message">Sei sicuro di voler eliminare questo professore?</p>
            <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:12px;">
                <button id="confirm-cancel" class="btn-cancel-sidebar">Annulla</button>
                <button id="confirm-delete" class="btn-save">Elimina</button>
            </div>
        </div>
    </div>

    <script src="{{ url('/js/professori-snippet-json.js') }}?v=2"></script>

</body>
</html>
