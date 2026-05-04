@extends('layouts.site')

@section('title', 'Eventos e festas — ' . config('app.name'))

@section('content')
    <h1 class="h2 mb-4">Eventos e festas</h1>

    @if ($events->isEmpty())
        <p class="text-muted">Não há eventos registados de momento.</p>
    @else
        <div class="row g-4">
            @foreach ($events as $event)
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h2 class="h5 card-title">{{ $event->title }}</h2>
                            <p class="card-subtitle mb-2 text-muted">
                                {{ $event->starts_at->locale(app()->getLocale())->isoFormat('D [de] MMMM [de] YYYY, HH:mm') }}
                                @if ($event->ends_at)
                                    — {{ $event->ends_at->format('H:i') }}
                                @endif
                            </p>
                            <p class="card-text">{{ $event->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
