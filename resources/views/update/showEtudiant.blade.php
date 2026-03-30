
<div class="container mt-4">

 <div class="mb-3">
        <a href="{{ route('etudiants.create') }}"
           style="
                background: linear-gradient(135deg, #10b981, #047857);
                color:white;
                padding:8px 18px;
                border-radius:8px;
                text-decoration:none;
                font-weight:600;
                box-shadow:0 3px 8px rgba(0,0,0,0.35);
                transition:0.2s;
           "
           onmouseover="this.style.background='linear-gradient(135deg, #34d399, #065f46)'; this.style.transform='scale(1.05)';"
           onmouseout="this.style.background='linear-gradient(135deg, #10b981, #047857)'; this.style.transform='scale(1)';"
        >
            Ajouter un étudiant
        </a>
    </div>

    <h1 class="mb-4">Modifier un étudiant</h1>

    {{-- Sélection du groupe --}}
    <div class="card p-4 mb-4">
        <h4>Choisir un groupe</h4>

        <select id="groupeSelect" class="form-control mt-2">
            <option value="">-- Sélectionner un groupe --</option>
            @foreach($groupes as $groupe)
                <option value="{{ $groupe->id }}">{{ $groupe->nom }} {{ $groupe->session }} {{ $groupe->code }} [{{ $groupe->prof?->nom }} {{ $groupe->prof?->prenom }}]</option>
            @endforeach
        </select>
    </div>

    {{-- Liste des étudiants du groupe --}}
    <div class="card p-4">
        <h4>Liste des étudiants</h4>
        <table class="table table-bordered mt-3" id="tableEtudiants">
            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Modifier</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

<script>
    const etudiants = JSON.parse('{!! addslashes($etudiants->toJson()) !!}');

    document.getElementById('groupeSelect').addEventListener('change', function () {
        const groupeId = this.value;
        const tbody = document.querySelector('#tableEtudiants tbody');
        tbody.innerHTML = "";

        const filtres = etudiants.filter(e => e.groupe_id == groupeId);

        filtres.forEach(e => {
            tbody.innerHTML += `
                <tr>
                    <td>${e.nom}</td>
                    <td>${e.prenom}</td>
                    <td>
                        <a href="/etudiants/${e.id}/modifier" class="btn btn-primary">
                            Modifier
                        </a>

                        <form action="/etudiants/${e.id}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            `;
        });
    });
</script>

<style>
    /* ====== FOND FUTURISTE ANIMÉ ====== */
    body {
        background: radial-gradient(circle at 50% 50%, #00111f, #000000 70%);
        background-attachment: fixed;
        color: #cfe8ff;
        font-family: 'Segoe UI', sans-serif;
    }

    /* Lignes animées discrètes comme un "grid neon" */
    body::before {
        content: "";
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-image:
            linear-gradient(#0af2 1px, transparent 1px),
            linear-gradient(90deg, #0af2 1px, transparent 1px);
        background-size: 40px 40px;
        pointer-events: none;
        opacity: 0.2;
        animation: pulsate 4s infinite alternate;
    }

    @keyframes pulsate {
        from { opacity: 0.15; }
        to { opacity: 0.30; }
    }

    /* ====== TITRES ====== */
    h1, h4 {
        color: #77c9ff;
        font-weight: 600;
        letter-spacing: 1px;
        text-shadow: 0 0 12px #0af, 0 0 25px #0af8;
    }

    /* ====== CARDS ====== */
    .card {
        background: rgba(0, 0, 0, 0.6);
        border: 1px solid #0af8;
        border-radius: 14px;
        box-shadow:
            0 0 15px #0af4,
            inset 0 0 25px #0af2;
        backdrop-filter: blur(4px);
    }

    /* ====== SELECT ====== */
    select.form-control {
        background-color: #000;
        border: 1px solid #0af9;
        color: #9ed7ff;
        padding: 10px;
        border-radius: 8px;
        box-shadow: 0 0 10px #0af5;
        transition: 0.3s;
    }

    select.form-control:focus {
        outline: none;
        box-shadow: 0 0 18px #0af;
        border-color: #0af;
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

