@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <section class="home-intro">
        <h1>Panel de gestión del partido</h1>
        <p>Administra desde un solo lugar los shop, pet y person.</p>
    </section>

    <section class="home-grid" aria-label="Secciones del sistema">
        <article class="home-card">
            <h2>shop</h2>
            <p>Consulta y administra los shop registrados.</p>
            <a class="button button-primary" href="{{ route('shop.index') }}">Ver shop</a>
        </article>
        <article class="home-card">
            <h2>pet</h2>
            <p>Consulta los pet y sus datos registrados.</p>
            <a class="button button-primary" href="{{ route('pet.index') }}">Ver pet</a>
        </article>
        <article class="home-card">
            <h2>person</h2>
            <p>Consulta y administra las person de los pet.</p>
            <a class="button button-primary" href="{{ route('person.index') }}">Ver person</a>
        </article>
    </section>
@endsection