@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Administração</span>
        <h1>Meu Salão</h1>
        <p>Personalize as informações exibidas para sua equipe e seus clientes.</p>
    </div>
</div>

<form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="panel-card">
                <h2 class="h5 mb-4">Identidade e contato</h2>

                <div class="mb-3">
                    <label class="form-label">Nome da barbearia</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $settings->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Logo</label>
                    <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <div class="form-text">JPG, PNG ou WebP, com no máximo 2 MB.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Endereço completo</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', $settings->address) }}">
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Telefone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $settings->phone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $settings->whatsapp) }}">
                    </div>
                </div>

                <div class="mt-3 mb-3">
                    <label class="form-label">Instagram</label>
                    <div class="input-group">
                        <span class="input-group-text">@</span>
                        <input type="text" name="instagram" class="form-control" value="{{ old('instagram', ltrim((string) $settings->instagram, '@')) }}">
                    </div>
                </div>

                <div>
                    <label class="form-label">Descrição curta</label>
                    <textarea name="short_description" class="form-control" rows="4">{{ old('short_description', $settings->short_description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="panel-card mb-4">
                <h2 class="h5 mb-4">Prévia da marca</h2>
                <div class="brand-preview">
                    @if($settings->logo_url)
                        <img src="{{ $settings->logo_url }}" alt="Logo atual">
                    @else
                        <div class="brand-placeholder">AS</div>
                    @endif
                    <strong>{{ $settings->name ?: 'Agenda Salão' }}</strong>
                </div>
            </div>

            <div class="panel-card">
                <h2 class="h5 mb-4">Horário de funcionamento</h2>

                @foreach($dayLabels as $day => $label)
                    @php($hours = old("business_hours.$day", $businessHours[$day]))
                    <div class="business-hour-row">
                        <div class="fw-semibold">{{ $label }}</div>
                        <input type="hidden" name="business_hours[{{ $day }}][closed]" value="0">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="business_hours[{{ $day }}][closed]" value="1" @checked((bool) $hours['closed'])>
                            <label class="form-check-label">Fechado</label>
                        </div>
                        <input type="time" name="business_hours[{{ $day }}][open]" class="form-control form-control-sm" value="{{ $hours['open'] }}" required>
                        <span>até</span>
                        <input type="time" name="business_hours[{{ $day }}][close]" class="form-control form-control-sm" value="{{ $hours['close'] }}" required>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="form-actions mt-4">
        <button class="btn btn-primary btn-lg" type="submit">Salvar configurações</button>
    </div>
</form>
@endsection
