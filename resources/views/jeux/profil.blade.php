@extends('layout.app')

@section('title', 'Mon profil')

@section('contenu')
<div class="container mt-5" style="max-width:600px; color:white;">

    <h1>Mon profil</h1>

    <div style="margin-top:30px; background:#1f2937; padding:30px; border-radius:12px; box-shadow: 0 0 15px rgba(0,0,0,0.7); text-align:center;">

        {{-- Infos utilisateur --}}
        <p style="font-size:22px; font-weight:700; margin-bottom:6px;">{{ $user->login }}</p>
        <p style="color:#94a3b8; font-size:16px; margin-bottom:20px;">{{ $user->email }}</p>
        @php
    $roleColor = match($user->role) {
        'admin' => 'bg-red-600 text-white',
        'etudiant' => 'bg-blue-600 text-white',
        'visiteur' => 'bg-gray-500 text-white',
        default => 'bg-gray-400 text-white',
    };
@endphp

<p style="
        display: inline-block;
        padding:6px 14px;
        border-radius:20px;
        font-weight:600;
        font-size:14px;
        background: {{ $user->role == 'admin' ? '#ef4444' : ($user->role == 'etudiant' ? '#3b82f6' : '#6b7280') }};
        color:white;
        margin-bottom:20px;
        text-transform: capitalize;
">
    {{ $user->role }}
</p>

<br>

        {{-- Bouton Modifier --}}
        <a href=""
           style="
                display: inline-block;
                margin-top: 25px;
                background: linear-gradient(135deg, #3b82f6, #2563eb);
                color: white;
                padding: 12px 28px;
                border-radius: 30px;
                font-weight: 700;
                text-decoration: none;
                box-shadow: 0 0 12px rgba(59, 130, 246, 0.7);
                transition: all 0.3s ease;
                position: relative;
                z-index: 1000;
           "
           onmouseover="this.style.background='linear-gradient(135deg, #2563eb, #1e40af)'; this.style.boxShadow='0 0 20px rgba(37, 99, 235, 0.9)'; this.style.transform='scale(1.05)';"
           onmouseout="this.style.background='linear-gradient(135deg, #3b82f6, #2563eb)'; this.style.boxShadow='0 0 12px rgba(59, 130, 246, 0.7)'; this.style.transform='scale(1)';"
        >
            Modifier mon profil
        </a>
    </div>

</div>
@endsection
