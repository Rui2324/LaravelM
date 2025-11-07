@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Painel do Administrador</h1>
    <p>Bem-vindo, {{ Auth::user()->name }} (admin).</p>
</div>
@endsection
