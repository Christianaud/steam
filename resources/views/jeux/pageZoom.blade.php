@extends('layout.app')

@section('titre', 'Zoom')

@section('contenu')

<article class="container">
        <div class="row g-0">
            <div class="col-md-8">
                <img src="{{ asset('image/pageAcceuilImage/eafc26-1.webp') }}" class="d-block w-100" alt="EAFC 26">
            </div>
            <div class="col-md-4 text-white bg-dark p-3">
                <h3>EAFC 26</h3>
                <div class="row">
                <div class="col-6 mb-2"><img src="{{ asset('image/pageAcceuilImage/eafc26-2.webp') }}" class="img-thumbnail" /></div>
                <div class="col-6 mb-2"><img src="{{ asset('image/pageAcceuilImage/eafc26-3.webp') }}" class="img-thumbnail" /></div>
                <div class="col-6 mb-2"><img src="{{ asset('image/pageAcceuilImage/eafc26-4.webp') }}" class="img-thumbnail" /></div>
                <div class="col-6 mb-2"><img src="{{ asset('image/pageAcceuilImage/logo-eafc26.webp') }}" class="img-thumbnail" /></div>
            </div>
        </div>
    </div>
</article>

@endsection