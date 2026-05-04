@extends('layouts.site')

@section('title', 'Início — ' . config('app.name'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="h2 mb-3">Bem-vindo</h1>
            <p class="lead">
                Canal oficial de informações da <strong>Paróquia Nossa Senhora da Glória</strong> (Igreja Católica Ucraniana).
                Consulte os horários das missas, a agenda de eventos e festas, e cadastre-se para aceder à área da conta.
            </p>
            <p class="text-muted">
                Aqui centralizamos celebrações, catequese, grupos de jovens, apostolado da oração, grupo de dança e festas tradicionais,
                para que a comunidade aceda de forma clara e organizada.
            </p>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="{{ route('missas.index') }}" class="btn btn-primary">Ver horários das missas</a>
                <a href="{{ route('eventos.index') }}" class="btn btn-outline-primary">Ver eventos e festas</a>
            </div>
        </div>
    </div>
@endsection
