@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-crown"></i> Dashboard Admin</h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="stat-value">{{ $stats['total_users'] }}</div>
            <small class="text-muted">Utilisateurs</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="stat-value">{{ $stats['agents'] }}</div>
            <small class="text-muted">Agents</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="stat-value">{{ $stats['clients'] }}</div>
            <small class="text-muted">Clients</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="stat-value">{{ $stats['total_tickets'] }}</div>
            <small class="text-muted">Tickets</small>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div style="font-size: 24px; font-weight: bold; color: #ffc107;">{{ $stats['open_tickets'] }}</div>
            <small class="text-muted">En attente</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div style="font-size: 24px; font-weight: bold; color: #0dcaf0;">{{ Illuminate\Support\Facades\DB::table('tickets')->where('statut', 'en_cours')->count() }}</div>
            <small class="text-muted">En cours</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div style="font-size: 24px; font-weight: bold; color: #198754;">{{ $stats['resolved_tickets'] }}</div>
            <small class="text-muted">Résolus</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div style="font-size: 24px; font-weight: bold; color: #dc3545;">{{ Illuminate\Support\Facades\DB::table('tickets')->where('statut', 'rejete')->count() }}</div>
            <small class="text-muted">Rejetés</small>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-users"></i> Gestion des utilisateurs</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">Voir et gérer tous les utilisateurs du système</p>
                <a href="{{ route('admin.users') }}" class="btn btn-primary w-100">
                    <i class="fas fa-arrow-right"></i> Voir tous les utilisateurs
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-bar"></i> Statistiques</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">Consulter les statistiques détaillées des tickets</p>
                <a href="{{ route('admin.statistiques') }}" class="btn btn-primary w-100">
                    <i class="fas fa-arrow-right"></i> Voir les statistiques
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h5><i class="fas fa-list"></i> Derniers tickets (10)</h5>
    </div>
    <div class="card-body">
        @if($recentTickets->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Client</th>
                            <th>Agent</th>
                            <th>Priorité</th>
                            <th>Statut</th>
                            <th>Créé</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTickets as $ticket)
                        <tr>
                            <td><strong>#{{ $ticket->id }}</strong></td>
                            <td>{{ Str::limit($ticket->titre, 25) }}</td>
                            <td>{{ $ticket->user->name }}</td>
                            <td>
                                @if($ticket->agent)
                                    <span class="badge bg-info">{{ $ticket->agent->name }}</span>
                                @else
                                    <span class="badge bg-secondary">-</span>
                                @endif
                            </td>
                            <td>
                                @if($ticket->priorite == 'haute')
                                    <span class="badge bg-danger">{{ $ticket->priorite }}</span>
                                @elseif($ticket->priorite == 'moyenne')
                                    <span class="badge bg-warning text-dark">{{ $ticket->priorite }}</span>
                                @else
                                    <span class="badge bg-success">{{ $ticket->priorite }}</span>
                                @endif
                            </td>
                            <td>
                                @if($ticket->statut == 'en_attente')
                                    <span class="badge bg-secondary">En attente</span>
                                @elseif($ticket->statut == 'en_cours')
                                    <span class="badge bg-info">En cours</span>
                                @elseif($ticket->statut == 'resolu')
                                    <span class="badge bg-success">Résolu</span>
                                @else
                                    <span class="badge bg-danger">Rejeté</span>
                                @endif
                            </td>
                            <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">Aucun ticket</div>
        @endif
    </div>
</div>
@endsection
