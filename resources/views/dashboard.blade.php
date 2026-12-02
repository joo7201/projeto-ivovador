<x-layout title="Dashboard">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-3 border-bottom">
        <h1 class="h2"><i class="bi bi-speedometer2 text-primary me-2"></i>Dashboard Administrativo</h1>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4 mb-4">
        <div class="col">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white-50">Pacientes cadastrados</h6>
                            <h3 class="mb-0">{{ $totalPatients }}</h3>
                        </div>
                        <i class="bi bi-people fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white-50">Dentistas cadastrados</h6>
                            <h3 class="mb-0">{{ $totalDentists }}</h3>
                        </div>
                        <i class="bi bi-person-badge fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white-50">Total de agendamentos</h6>
                            <h3 class="mb-0">{{ $totalAppointments }}</h3>
                        </div>
                        <i class="bi bi-calendar-check fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 g-4">
        <div class="col">
            <div class="card">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-calendar-today me-2"></i>Agendamentos de hoje</h6></div>
                <div class="card-body">
                    <p class="text-center fs-4 fw-bold text-primary">{{ $todayAppointments }}</p>
                    @if($todayAppointmentsList->count())
                        <div class="table-responsive mt-3">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr><th>Paciente</th><th>Dentista</th><th>Horário</th><th>Status</th></tr>
                                </thead>
                                <tbody>
                                    @foreach($todayAppointmentsList as $ap)
                                        <tr>
                                            <td>{{ $ap->patient->name }}</td>
                                            <td>{{ $ap->dentist->name }}</td>
                                            <td>{{ \Carbon\Carbon::parse($ap->time)->format('H:i') }}</td>
                                            <td><span class="badge bg-{{ $ap->status === 'Confirmado' ? 'success' : ($ap->status === 'Concluído' ? 'primary' : 'warning') }}">{{ $ap->status }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Nenhum agendamento para hoje.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-journal-medical me-2"></i>Atendimentos concluídos</h6></div>
                <div class="card-body">
                    <p class="text-center fs-4 fw-bold text-success">{{ $completedTreatments }}</p>
                    <p class="text-muted small text-center">Total de registros de atendimento no sistema.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <a href="{{ route('patients.create') }}" class="btn btn-primary me-2"><i class="bi bi-person-plus"></i> Novo Paciente</a>
        <a href="{{ route('appointments.create') }}" class="btn btn-success"><i class="bi bi-calendar-plus"></i> Novo Agendamento</a>
    </div>
</x-layout>
