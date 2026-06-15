@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Área do cliente</span>
        <h1>Novo agendamento</h1>
        <p>Escolha serviço, profissional e um horário disponível.</p>
    </div>
</div>

<form action="{{ route('client.appointments.store') }}" method="POST" class="panel-card form-card">
    @csrf
    <div class="row g-4">
        <div class="col-12">
            <div class="booking-steps" aria-label="Etapas do agendamento">
                <span class="active">1. Serviço</span>
                <span>2. Profissional</span>
                <span>3. Data e horário</span>
                <span>4. Confirmação</span>
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="service_id">Serviço</label>
            <select name="service_id" id="service_id" class="form-select form-select-lg" required>
                <option value="">Selecione</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                        {{ $service->name }} · {{ $service->duration }} min · R$ {{ number_format($service->price, 2, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="professional_id">Profissional</label>
            <select name="professional_id" id="professional_id" class="form-select form-select-lg" required>
                <option value="">Selecione</option>
                @foreach($professionals as $professional)
                    <option value="{{ $professional->id }}" @selected(old('professional_id') == $professional->id)>
                        {{ $professional->name }} · {{ $professional->specialty }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="appointment_date">Data</label>
            <input type="date" name="appointment_date" id="appointment_date"
                class="form-control form-control-lg" min="{{ today()->toDateString() }}"
                value="{{ old('appointment_date') }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="start_time">Horário disponível</label>
            <select name="start_time" id="start_time" class="form-select form-select-lg" required disabled>
                <option value="">Preencha serviço, profissional e data</option>
            </select>
            <div id="slot_feedback" class="form-text"></div>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="phone">WhatsApp para confirmações</label>
            <input type="tel" name="phone" id="phone" class="form-control form-control-lg"
                value="{{ old('phone', $client->phone) }}" required autocomplete="tel"
                placeholder="(11) 99999-9999">
            <div class="form-text">O lembrete será enviado para este número.</div>
        </div>

        <div class="col-12">
            <label class="form-label" for="notes">Observações</label>
            <textarea id="notes" name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary btn-lg">Confirmar agendamento</button>
        <a href="{{ route('client.dashboard') }}" class="btn btn-outline-secondary">Voltar</a>
    </div>
</form>

<script>
    const service = document.getElementById('service_id');
    const professional = document.getElementById('professional_id');
    const date = document.getElementById('appointment_date');
    const time = document.getElementById('start_time');
    const feedback = document.getElementById('slot_feedback');
    const oldTime = @json(old('start_time'));

    async function loadAvailableTimes() {
        if (!service.value || !professional.value || !date.value) {
            time.disabled = true;
            return;
        }

        time.disabled = true;
        time.innerHTML = '<option>Carregando horários...</option>';
        feedback.textContent = '';

        const url = new URL(@json(url('/api/appointments/available-times')));
        url.searchParams.set('service_id', service.value);
        url.searchParams.set('professional_id', professional.value);
        url.searchParams.set('date', date.value);

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
            });

            if (!response.ok) {
                throw new Error('Falha ao consultar os horários.');
            }

            const payload = await response.json();
            const slots = payload.data ?? [];

            time.innerHTML = slots.length
                ? '<option value="">Selecione um horário</option>'
                : '<option value="">Nenhum horário disponível</option>';

            slots.forEach((slot) => {
                const option = new Option(slot.label, slot.start, false, slot.start === oldTime);
                time.add(option);
            });

            time.disabled = slots.length === 0;
            feedback.textContent = slots.length
                ? `${slots.length} horário(s) disponível(is).`
                : 'Tente outra data ou profissional.';
        } catch {
            time.innerHTML = '<option value="">Erro ao carregar horários</option>';
            feedback.textContent = 'Atualize a página e tente novamente.';
        }
    }

    [service, professional, date].forEach((field) => {
        field.addEventListener('change', loadAvailableTimes);
    });

    loadAvailableTimes();
</script>
@endsection
