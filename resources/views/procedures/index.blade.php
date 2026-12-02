<x-layout title="Procedimentos">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="bi bi-tools text-primary me-2"></i>Procedimentos</h2>
        <a href="{{ route('procedures.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Novo Procedimento</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Valor</th>
                    <th>Tempo estimado</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($procedures as $proc)
                    <tr>
                        <td>{{ $proc->name }}</td>
                        <td>{{ $proc->description }}</td>
                        <td>R$ {{ number_format($proc->value, 2, ',', '.') }}</td>
                        <td>{{ $proc->estimated_time }} min</td>
                        <td class="text-end">
                            <a href="{{ route('procedures.edit', $proc) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('procedures.destroy', $proc) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir este procedimento?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $procedures->links() }}
</x-layout>
