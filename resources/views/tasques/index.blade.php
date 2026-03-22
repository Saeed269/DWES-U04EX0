@extends('layouts.base')

@section('content')
<h1>Llistat de tasques</h1>
<ul>
    @foreach ($tasques as $t)
        <li>
            <strong>{{ $t->title }}</strong>
            Categoria: {{ $t->categoria->name ?? 'Sense categoria' }}
            <a href="{{ route('tasques.edit', $t) }}">Editar</a>
            <a href="{{ route('tasques.destroy', $t) }}" onclick="return confirm('Segur?')">Eliminar</a>
        </li>
    @endforeach
</ul>
@endsection