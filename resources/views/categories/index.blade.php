@extends('layouts.base')

@section('content')
<h1>Llista de categories</h1>
<a href="{{ route('categories.create') }}">Nova categoria</a>
<ul>
    @foreach ($categories as $categoria)
        <li>
            {{ $categoria->name }}
            <a href="{{ route('categories.edit', $categoria) }}">Editar</a>
            <form action="{{ route('categories.destroy', $categoria) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </li>
    @endforeach
</ul>
@endsection