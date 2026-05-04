@extends('layouts.site')

@section('title', 'Horários das missas — ' . config('app.name'))

@section('content')
    <h1 class="h2 mb-4">Horários das missas</h1>
    <p class="text-muted mb-4">Datas e horários no fuso {{ config('app.timezone') }}.</p>

    @if ($masses->isEmpty())
        <p class="text-muted">Não há horários registados de momento.</p>
    @else
        <div class="table-responsive shadow-sm rounded bg-white">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Data e hora</th>
                        <th scope="col">Título</th>
                        <th scope="col">Notas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($masses as $mass)
                        <tr>
                            <td>{{ $mass->starts_at->locale(app()->getLocale())->isoFormat('dddd, D [de] MMMM [de] YYYY — HH:mm') }}</td>
                            <td>{{ $mass->title ?? 'Missa' }}</td>
                            <td>{{ $mass->notes ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
