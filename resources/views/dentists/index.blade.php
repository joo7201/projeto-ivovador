<x-layout title="Dentistas">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="bi bi-person-badge text-primary me-2"></i>Dentistas</h2>
        <a href="{{ route('dentists.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> Novo Dentista</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nome</th>
                    <th>CRO</th>
                    <th>Especialidade</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dentists as $d)
                    <tr>
                        <td>{{ $d->name }}</td>
                        <td>{{ $d->cro }}</td>
                        <td>{{ $d->specialty }}</td>
                        <td>{{ $d->phone }}</td>
                        <td>{{ $d->email }}</td>
                        <td class="text-end">
                            <a href="{{ route('dentists.edit', $d) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('dentists.destroy', $d) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir este dentista?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $dentists->links() }}
</x-layout>
