<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<title> Suppréssion </title>
<style>
    body {
        margin: 0;
        padding: 0;
        background: #0d0f1a;
        font-family: Arial, sans-serif;
    }

     /* ====== TABLE ====== */
    table {
        color: #cfe8ff;
    }

    thead.table-dark th {
        background: #002a47 !important;
        border-bottom: 2px solid #0af;
        color: #b7e5ff;
        text-shadow: 0 0 6px #0af;
    }

    tbody tr {
        transition: background 0.25s, transform 0.25s;
    }

    tbody tr:hover {
        background: rgba(0, 102, 153, 0.25);
        transform: scale(1.01);
        box-shadow: 0 0 6px #0af;
    }

    td, th {
        border: 1px solid #0af4 !important;
    }

    /* ====== BOUTONS FUTURISTES ====== */
    .btn-primary {
        background: linear-gradient(135deg, #003f66, #005f99);
        border: 1px solid #0af;
        color: #bde9ff;
        border-radius: 8px;
        padding: 8px 16px;
        box-shadow: 0 0 12px #0af9;
        transition: 0.25s;
    }

    .btn-primary:hover {
        box-shadow: 0 0 25px #0af;
        transform: translateY(-2px);
    }

    .btn-danger {
        background: linear-gradient(135deg, #600, #a00);
        border: 1px solid #f33;
        box-shadow: 0 0 12px #f33;
        color: #ffdede;
        border-radius: 8px;
        transition: 0.25s;
    }

    .btn-danger:hover {
        box-shadow: 0 0 25px #f33;
        transform: translateY(-2px);
    }
</style>
</head>
<body>
    <div class="container">
        <h1>Formulaire de suppression </h1>
        @yield('contenu')
    </div>
</body>
</html>