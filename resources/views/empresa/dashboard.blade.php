@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Painel da Empresa</h1>
    <p>Bem-vindo, {{ Auth::user()->name }} (empresa).</p>
</div>
@endsection
