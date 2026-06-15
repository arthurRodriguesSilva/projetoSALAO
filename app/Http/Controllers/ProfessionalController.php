<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfessionalRequest;
use App\Models\Professional;

class ProfessionalController extends Controller
{
    public function index()
    {
        $professionals = Professional::orderBy('name')->get();

        return view('professionals.index', compact('professionals'));
    }

    public function create()
    {
        return view('professionals.create');
    }

    public function store(StoreProfessionalRequest $request)
    {
        Professional::create($request->validated() + ['active' => true]);

        return redirect()->route('professionals.index')
            ->with('success', 'Profissional cadastrado com sucesso.');
    }

    public function edit(Professional $professional)
    {
        return view('professionals.edit', compact('professional'));
    }

    public function update(StoreProfessionalRequest $request, Professional $professional)
    {
        $professional->update($request->validated());

        return redirect()->route('professionals.index')
            ->with('success', 'Profissional atualizado com sucesso.');
    }

    public function destroy(Professional $professional)
    {
        if ($professional->appointments()->exists()) {
            return back()->with('error', 'Não é possível excluir um profissional com agendamentos.');
        }

        $professional->delete();

        return redirect()->route('professionals.index')
            ->with('success', 'Profissional excluído com sucesso.');
    }
}
