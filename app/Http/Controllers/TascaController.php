<?php

namespace App\Http\Controllers;

use App\Models\Tasca;
use App\Models\Categoria;
use Illuminate\Http\Request;

class TascaController extends Controller
{
    public function index()
    {
        $tasques = Tasca::orderBy('created_at', 'desc')->get();
        return view('tasques.index', compact('tasques'));
    }

    public function create()
    {
        $categories = Categoria::orderBy('name')->get();
        return view('tasques.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:150',
        ]);

        Tasca::create($request->only('title', 'description', 'categoria_id'));

        return redirect()->route('tasques.index');
    }

    public function edit(Tasca $tasca)
    {
        $categories = Categoria::orderBy('name')->get();
        return view('tasques.edit', compact('tasca', 'categories'));
    }

    public function update(Request $request, Tasca $tasca)
    {
        $request->validate([
            'title' => 'required|max:150',
        ]);

        $tasca->update($request->only('title', 'description', 'categoria_id'));

        return redirect()->route('tasques.index');
    }

    public function destroy(Tasca $tasca)
    {
        $tasca->delete();

        return redirect()->route('tasques.index');
    }
}