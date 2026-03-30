<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Formulaires</title>

<style>
    body {
        margin: 0;
        padding: 0;
        background: #0d0f1a;
        font-family: Arial, sans-serif;
    }

    .container {
        max-width: 1250px;
        margin: 60px auto;
        padding: 40px;
        background: rgba(10, 12, 22, 0.8);
        border-radius: 12px;
        box-shadow: 0 0 25px rgba(0, 140, 255, 0.4);
        border: 1px solid rgba(0, 140, 255, 0.3);
        backdrop-filter: blur(6px);
        animation: fadein 0.8s ease-out;
    }

    h1 {
        text-align: center;
        margin-bottom: 25px;
        color: #69c9ff;
        text-shadow: 0 0 10px #008cff;
    }

    label {
        display: block;
        margin: 15px 0 5px;
        font-weight: bold;
        color:rgb(99, 168, 247);
    }

    input, select, textarea {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #1b253b;
        background:rgb(201, 243, 236);
        outline: none;
        transition: 0.25s;
        box-shadow: inset 0 0 5px rgba(0, 140, 255, 0.25);
    }

    input:focus, select:focus, textarea:focus {
        box-shadow: 0 0 12px rgb(242, 245, 247), inset 0 0 10px #008cff;
        border-color: #008cff;
    }

    button {
        width: 100%;
        margin-top: 30px;
        padding: 14px;
        border: none;
        border-radius: 8px;
        font-size: 18px;
        font-weight: bold;
        background: #008cff;
        color: white;
        cursor: pointer;
        box-shadow: 0 0 12px #008cff;
        transition: 0.3s;
    }

    button:hover {
        background: #00aaff;
        box-shadow: 0 0 20px #00aaff;
    }

    @keyframes fadein {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

</head>
<body>
    <div class="container">
        <h1>Formulaire</h1>
        @yield('contenu')
    </div>
</body>
</html>
