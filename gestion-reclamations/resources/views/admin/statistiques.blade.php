@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-chart-bar"></i> Statistiques</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-pie-chart"></i> Tickets par statut</h5>
            </div>
            <div class="card-body">
                @if($ticketsParStatut->count() > 0)
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Statut</th>
                                <th class="text-end">Nombre</th>
                                <th class="text-end">%</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total = $ticketsParStatut->sum('total');
                            @endphp
                            @foreach($ticketsParStatut as $stat)
                            <tr>
                                <td>
                                    @if($stat->statut == 'en_attente')
                                        <span class="badge bg-secondary">En attente</span>
                                    @elseif($stat->statut == 'en_cours')
                                        <span class="badge bg-info">En cours</span>
                                    @elseif($stat->statut == 'resolu')
                                        <span class="badge bg-success">Résolu</span>
                                    @else
                                        <span class="badge bg-danger">Rejeté</span>
                                    @endif
                                </td>
                                <td class="text-end"><strong>{{ $stat->total }}</strong></td>
                                <td class="text-end">{{ $total > 0 ? round(($stat->total / $total) * 100, 2) : 0 }}%</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div style="margin-top: 20px;">
                        <div class="progress" style="height: 30px;">
                            @php
                                $colors = ['en_attente' => '#6c757d', 'en_cours' => '#0dcaf0', 'resolu' => '#198754', 'rejete' => '#dc3545'];
                                $offset = 0;
                            @endphp
                            @foreach($ticketsParStatut as $stat)
                                @php
                                    $percentage = $total > 0 ? (($stat->total / $total) * 100) : 0;
                                    $color = $colors[$stat->statut] ?? '#6c757d';
                                @endphp
                                <div class="progress-bar" role="progressbar" 
                                     style="width: {{ $percentage }}%; background-color: {{ $color }}; !important"
                                     aria-valuenow="{{ $stat->total }}" aria-valuemin="0" aria-valuemax="{{ $total }}"
                                     title="{{ $stat->statut }}: {{ $stat->total }}">
                                    @if($percentage > 10)
                                        {{ round($percentage, 1) }}%
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">Aucune donnée</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-line-chart"></i> Tickets par mois</h5>
            </div>
            <div class="card-body">
                @if($ticketsParMois->count() > 0)
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Mois</th>
                                <th class="text-end">Nombre</th>
                                <th class="text-end">Graphique</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $maxTickets = $ticketsParMois->max('total');
                            @endphp
                            @foreach($ticketsParMois as $stat)
                            <tr>
                                <td><strong>{{ $stat->mois }}</strong></td>
                                <td class="text-end">{{ $stat->total }}</td>
                                <td class="text-end">
                                    <div class="progress" style="height: 20px; width: 150px; display: inline-block;">
                                        @php
                                            $percentage = $maxTickets > 0 ? (($stat->total / $maxTickets) * 100) : 0;
                                        @endphp
                                        <div class="progress-bar bg-primary" role="progressbar" 
                                             style="width: {{ $percentage }}%;" 
                                             aria-valuenow="{{ $stat->total }}" aria-valuemin="0" aria-valuemax="{{ $maxTickets }}">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-info">Aucune donnée</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour au dashboard
    </a>
</div>
@endsection
