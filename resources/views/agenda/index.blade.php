@extends('layouts.app')

@section('content')
<div class="page-heading agenda-page-heading">
    <div>
        <span class="eyebrow">Central de operacoes</span>
        <h1>Agenda visual</h1>
        <p>Visualize horarios, profissionais e status em uma grade unica.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ Novo agendamento</a>
        @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('settings.edit') }}" class="btn btn-outline-secondary">Configurar</a>
        @endif
    </div>
</div>

<div class="agenda-toolbar panel-card">
    <form method="GET" action="{{ route('agenda') }}" class="agenda-filter-grid" data-loading-form>
        <input type="hidden" name="view" value="{{ $viewMode }}">

        <div>
            <label for="agenda-date" class="form-label">Data de referencia</label>
            <input id="agenda-date" type="date" name="date" value="{{ $date }}" class="form-control">
        </div>
        <div>
            <label for="agenda-professional" class="form-label">Profissional</label>
            <select id="agenda-professional" name="professional_id" class="form-select">
                <option value="">Todos</option>
                @foreach($professionals as $professional)
                    <option value="{{ $professional->id }}" @selected(($filters['professional_id'] ?? null) == $professional->id)>
                        {{ $professional->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="agenda-service" class="form-label">Servico</label>
            <select id="agenda-service" name="service_id" class="form-select">
                <option value="">Todos</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" @selected(($filters['service_id'] ?? null) == $service->id)>
                        {{ $service->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="agenda-status" class="form-label">Status</label>
            <select id="agenda-status" name="status" class="form-select">
                <option value="">Todos</option>
                <option value="scheduled" @selected(($filters['status'] ?? null) === 'scheduled')>Pendente</option>
                <option value="confirmed" @selected(($filters['status'] ?? null) === 'confirmed')>Confirmado</option>
                <option value="done" @selected(($filters['status'] ?? null) === 'done')>Finalizado</option>
                <option value="canceled" @selected(($filters['status'] ?? null) === 'canceled')>Cancelado</option>
            </select>
        </div>
        <div>
            <label for="agenda-search" class="form-label">Busca</label>
            <input id="agenda-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                   class="form-control" placeholder="Cliente, servico...">
        </div>
        <div class="agenda-filter-actions">
            <button type="submit" class="btn btn-primary" data-loading-button>Aplicar filtros</button>
            <a href="{{ route('agenda') }}" class="btn btn-outline-secondary">Limpar</a>
        </div>
    </form>
</div>

<div class="agenda-viewbar">
    <div class="agenda-view-switcher" role="group" aria-label="Visualizacao da agenda">
        @foreach(['day' => 'Dia', 'week' => 'Semana', 'professional' => 'Profissional'] as $mode => $label)
            <a href="{{ route('agenda', array_merge(request()->except('view'), ['view' => $mode])) }}"
               class="{{ $viewMode === $mode ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="agenda-period-navigation">
        <a href="{{ route('agenda', array_merge(request()->query(), ['date' => $previousDate])) }}"
           class="btn btn-sm btn-outline-secondary" aria-label="Periodo anterior">&larr;</a>
        <div>
            <strong>{{ $periodLabel }}</strong>
            <small>{{ $viewMode === 'day' ? 'Visao por profissional' : 'Visao semanal' }}</small>
        </div>
        <a href="{{ route('agenda', array_merge(request()->query(), ['date' => $nextDate])) }}"
           class="btn btn-sm btn-outline-secondary" aria-label="Proximo periodo">&rarr;</a>
    </div>

    <a href="{{ route('agenda', array_merge(request()->except('date'), ['date' => today()->toDateString()])) }}"
       class="btn btn-sm btn-outline-primary">Hoje</a>
</div>

<div class="agenda-workspace">
    <aside class="agenda-summary-panel">
        <div class="agenda-professional-card">
            <div class="professional-avatar">
                {{ strtoupper(substr($selectedProfessional?->name ?? 'A', 0, 1)) }}
            </div>
            <div>
                <small>{{ $selectedProfessional ? 'Profissional selecionado' : 'Visao da equipe' }}</small>
                <h2>{{ $selectedProfessional?->name ?? 'Todos os profissionais' }}</h2>
                <p>{{ $selectedProfessional?->specialty ?? 'Resumo do periodo filtrado' }}</p>
            </div>
        </div>

        <div class="agenda-summary-grid">
            <div><strong>{{ $summary['total'] }}</strong><span>Agendados</span></div>
            <div><strong>{{ $summary['done'] }}</strong><span>Finalizados</span></div>
            <div><strong>{{ $summary['confirmed'] }}</strong><span>Confirmados</span></div>
            <div><strong>{{ $summary['canceled'] }}</strong><span>Cancelados</span></div>
        </div>

        <div class="agenda-side-list">
            <div>
                <span>Horarios livres</span>
                <strong>{{ $summary['available'] }}</strong>
            </div>
            <div>
                <span>Pendentes</span>
                <strong>{{ $summary['scheduled'] }}</strong>
            </div>
            @if($summary['outside_hours'] > 0)
                <div>
                    <span>Fora do expediente</span>
                    <strong>{{ $summary['outside_hours'] }}</strong>
                </div>
            @endif
        </div>

        <div class="agenda-legend">
            <h3>Legenda</h3>
            <span><i class="legend-confirmed"></i> Confirmado</span>
            <span><i class="legend-scheduled"></i> Pendente</span>
            <span><i class="legend-done"></i> Finalizado</span>
            <span><i class="legend-canceled"></i> Cancelado</span>
        </div>

        @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('reports.index', ['start_date' => request('date', $date), 'end_date' => request('date', $date)]) }}"
               class="btn btn-outline-primary w-100">Relatorio da agenda</a>
        @endif
    </aside>

    <section class="agenda-grid-card">
        @if(count($columns))
            <div class="agenda-grid-scroll">
                <div class="agenda-schedule-grid"
                     style="--agenda-columns: {{ count($columns) }}; --agenda-rows: {{ count($slots) }};">
                    <div class="agenda-grid-corner">Horario</div>

                    @foreach($columns as $columnIndex => $column)
                        <div class="agenda-column-header {{ $column['today'] ? 'is-today' : '' }}"
                             style="grid-column: {{ $columnIndex + 2 }}; grid-row: 1;">
                            <strong>{{ $column['label'] }}</strong>
                            <small>{{ $column['subtitle'] }}</small>
                        </div>
                    @endforeach

                    @foreach($slots as $slotIndex => $slot)
                        <div class="agenda-time-label" style="grid-column: 1; grid-row: {{ $slotIndex + 2 }};">
                            {{ $slot }}
                        </div>
                        @foreach($columns as $columnIndex => $column)
                            <div class="agenda-slot {{ $column['today'] ? 'is-today' : '' }}"
                                 style="grid-column: {{ $columnIndex + 2 }}; grid-row: {{ $slotIndex + 2 }};"></div>
                        @endforeach
                    @endforeach

                    @foreach($cards as $card)
                        @php($appointment = $card['appointment'])
                        <button type="button"
                                class="appointment-card appointment-{{ $appointment->status }}"
                                style="grid-column: {{ $card['column'] }}; grid-row: {{ $card['row'] }} / span {{ $card['rowSpan'] }};"
                                data-bs-toggle="modal"
                                data-bs-target="#appointmentDetailsModal"
                                data-appointment-id="{{ $appointment->id }}"
                                data-client="{{ $appointment->client?->name ?? 'Sem cliente' }}"
                                data-service="{{ $appointment->service?->name ?? 'Sem servico' }}"
                                data-professional="{{ $appointment->professional?->name ?? 'Sem profissional' }}"
                                data-date="{{ $appointment->appointment_date->format('d/m/Y') }}"
                                data-time="{{ substr($appointment->start_time, 0, 5) }} - {{ substr($appointment->end_time, 0, 5) }}"
                                data-status="{{ $appointment->statusLabel() }}"
                                data-status-code="{{ $appointment->status }}"
                                data-price="R$ {{ number_format((float) ($appointment->price ?? $appointment->service?->price ?? 0), 2, ',', '.') }}"
                                data-notes="{{ $appointment->notes ?? 'Sem observacoes' }}"
                                data-confirm-url="{{ route('appointments.confirm', $appointment) }}"
                                data-cancel-url="{{ route('appointments.cancel', $appointment) }}"
                                data-done-url="{{ auth()->user()->hasRole('admin') ? route('appointments.done', $appointment) : '' }}">
                            <span class="appointment-card-time">
                                {{ substr($appointment->start_time, 0, 5) }} - {{ substr($appointment->end_time, 0, 5) }}
                            </span>
                            <strong>{{ $appointment->service?->name ?? 'Servico' }}</strong>
                            <span>{{ $appointment->client?->name ?? 'Sem cliente' }}</span>
                            <small>{{ $appointment->professional?->name ?? 'Sem profissional' }}</small>
                        </button>
                    @endforeach
                </div>
            </div>
        @else
            <div class="empty-state">
                Cadastre um profissional ativo para visualizar a grade da agenda.
            </div>
        @endif
    </section>
</div>

<div class="modal fade" id="appointmentDetailsModal" tabindex="-1" aria-labelledby="appointmentDetailsTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content appointment-modal">
            <div class="modal-header">
                <div>
                    <span class="eyebrow">Detalhes do horario</span>
                    <h2 class="modal-title h4" id="appointmentDetailsTitle">Agendamento</h2>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div class="appointment-detail-grid">
                    <div><span>Cliente</span><strong data-detail="client"></strong></div>
                    <div><span>Servico</span><strong data-detail="service"></strong></div>
                    <div><span>Profissional</span><strong data-detail="professional"></strong></div>
                    <div><span>Data e horario</span><strong><span data-detail="date"></span> · <span data-detail="time"></span></strong></div>
                    <div><span>Valor</span><strong data-detail="price"></strong></div>
                    <div><span>Status</span><strong data-detail="status"></strong></div>
                    <div class="appointment-detail-notes"><span>Observacoes</span><p data-detail="notes"></p></div>
                </div>
            </div>
            <div class="modal-footer appointment-modal-actions">
                <form method="POST" data-action-form="confirm">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success" type="submit">Confirmar</button>
                </form>
                <form method="POST" data-action-form="done">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-primary" type="submit">Finalizar</button>
                </form>
                <form method="POST" data-action-form="cancel">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-outline-danger" type="submit">Cancelar</button>
                </form>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('appointmentDetailsModal');

    modal?.addEventListener('show.bs.modal', event => {
        const card = event.relatedTarget;
        const detail = name => modal.querySelector(`[data-detail="${name}"]`);

        ['client', 'service', 'professional', 'date', 'time', 'price', 'status', 'notes']
            .forEach(name => {
                const element = detail(name);
                if (element) {
                    element.textContent = card.dataset[name] || '';
                }
            });

        const status = card.dataset.statusCode;
        const actions = {
            confirm: status === 'scheduled',
            cancel: ['scheduled', 'confirmed'].includes(status),
            done: status === 'confirmed' && Boolean(card.dataset.doneUrl),
        };

        Object.entries(actions).forEach(([action, visible]) => {
            const form = modal.querySelector(`[data-action-form="${action}"]`);
            const url = card.dataset[`${action}Url`];
            form.hidden = !visible;
            if (visible) {
                form.action = url;
            }
        });
    });

    document.querySelectorAll('[data-loading-form]').forEach(form => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('[data-loading-button]');
            if (button) {
                button.disabled = true;
                button.textContent = 'Carregando...';
            }
        });
    });
});
</script>
@endsection
