@extends('layouts.app')

@section('title', '- Home')

@section('content')
    <h1>Ciao, Martina! 🚀</h1>
    <p>Benvenuta nel tuo nuovo progetto creativo.</p>
    <br>
    <a href="{{ route('start') }}" class="btn-laravel">Pronta per Laravel?</a>
@endsection