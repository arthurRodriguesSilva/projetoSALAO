<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('name')->get();

        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(StoreServiceRequest $request)
    {
        Service::create($request->validated() + ['active' => true]);

        return redirect()->route('services.index')
            ->with('success', 'Serviço cadastrado com sucesso.');
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(StoreServiceRequest $request, Service $service)
    {
        $service->update($request->validated());

        return redirect()->route('services.index')
            ->with('success', 'Serviço atualizado com sucesso.');
    }

    public function destroy(Service $service)
    {
        if ($service->appointments()->exists()) {
            return back()->with('error', 'Não é possível excluir um serviço com agendamentos.');
        }

        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Serviço excluído com sucesso.');
    }
}
