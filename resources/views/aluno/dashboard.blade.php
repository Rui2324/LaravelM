@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Painel do Orientador</h1>
    <p>Bem-vindo, {{ Auth::user()->name }} (orientador).</p>
</div>
@endsection
