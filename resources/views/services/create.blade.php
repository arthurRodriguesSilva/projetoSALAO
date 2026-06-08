@extends('layouts.app')

@section('content')

<h1 class="mb-4">Novo Serviço</h1>

<form action="/services" method="POST" class="card p-4 shadow-sm">

    @csrf

    <div class="mb-3">
        <input
            type="text"
            name="name"
            class="form-control"
            placeholder="Nome"
        >
    </div>

    <div class="mb-3">
        <textarea
            name="description"
            class="form-control"
            placeholder="Descrição"
        ></textarea>
    </div>

    <div class="mb-3">
        <input
            type="number"
            step="0.01"
            name="price"
            class="form-control"
            placeholder="Preço"
        >
    </div>

    <div class="mb-3">
        <input
            type="number"
            name="duration"
            class="form-control"
            placeholder="Duração (min)"
        >
    </div>

    <button type="submit" class="btn btn-success">
        Salvar
    </button>

</form>

@endsection