<?php

namespace App\Http\Controllers;

use App\Models\Procedure;
use App\Http\Requests\StoreProcedureRequest;
use App\Http\Requests\UpdateProcedureRequest;

class ProcedureController extends Controller
{
    public function index()
    {
        $procedures = Procedure::orderBy('name')->paginate(10);
        return view('procedures.index', compact('procedures'));
    }

    public function create()
    {
        return view('procedures.create');
    }

    public function store(StoreProcedureRequest $request)
    {
        Procedure::create($request->validated());
        return redirect()->route('procedures.index')
            ->with('success', 'Procedimento cadastrado com sucesso.');
    }

    public function edit(Procedure $procedure)
    {
        return view('procedures.edit', compact('procedure'));
    }

    public function update(UpdateProcedureRequest $request, Procedure $procedure)
    {
        $procedure->update($request->validated());
        return redirect()->route('procedures.index')
            ->with('success', 'Procedimento atualizado com sucesso.');
    }

    public function destroy(Procedure $procedure)
    {
        $procedure->delete();
        return redirect()->route('procedures.index')
            ->with('success', 'Procedimento excluído com sucesso.');
    }
}
