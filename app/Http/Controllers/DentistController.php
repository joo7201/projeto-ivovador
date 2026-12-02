<?php

namespace App\Http\Controllers;

use App\Models\Dentist;
use App\Http\Requests\StoreDentistRequest;
use App\Http\Requests\UpdateDentistRequest;

class DentistController extends Controller
{
    public function index()
    {
        $dentists = Dentist::orderBy('name')->paginate(10);
        return view('dentists.index', compact('dentists'));
    }

    public function create()
    {
        return view('dentists.create');
    }

    public function store(StoreDentistRequest $request)
    {
        Dentist::create($request->validated());
        return redirect()->route('dentists.index')
            ->with('success', 'Dentista cadastrado com sucesso.');
    }

    public function edit(Dentist $dentist)
    {
        return view('dentists.edit', compact('dentist'));
    }

    public function update(UpdateDentistRequest $request, Dentist $dentist)
    {
        $dentist->update($request->validated());
        return redirect()->route('dentists.index')
            ->with('success', 'Dentista atualizado com sucesso.');
    }

    public function destroy(Dentist $dentist)
    {
        $dentist->delete();
        return redirect()->route('dentists.index')
            ->with('success', 'Dentista excluído com sucesso.');
    }
}
