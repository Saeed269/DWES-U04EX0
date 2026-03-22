@extends('layouts.base')

@section('content')
<h1>Editar categoria</h1>
<form action="{{ route('categories.update', $categoria) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nom categoria</label>
    <input type="text" name="name" value="{{ $categoria->name }}">
    <button type="submit">Actualitzar</button>
</form>
<a href="{{ route('categories.index') }}">Tornar</a>
@endsection