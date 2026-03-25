@extends('layouts.app')

@section('title', '- Iniziamo')

@section('content')
    <h1>Grandioso! ✨</h1>
    <p>Hai appena cambiato pagina usando una rotta Laravel denominata.</p>
    <p>Il viaggio verso il codice pulito inizia da qui.</p>
    <br>
    <a href="{{ route('home') }}" style="color: #f05340;">← Torna indietro</a>
@endsection