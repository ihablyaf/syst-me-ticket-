@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-list"></i> Mes Tickets</h2>
    </div>
    @if(Auth::user()->isClient())
    <div class="col-md-4 text-end">
        <a href="{{ route('tickets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouveau Ticket
        </a>
    </div>
    @endif
</div>

@if(Auth::user()->isClient())
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
            <small class="text-muted">Total</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div style="font-size: 24px; font-weight: bold; color: #ffc107;">{{ $stats['en_attente'] ?? 0 }}</div>
            <small class="text-muted">En Attente</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div style="font-size: 24px; font-weight: bold; color: #0dcaf0;">{{ $stats['en_cours'] ?? 0 }}</div>
            <small class="text-muted">En Cours</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div style="font-size: 24px; font-weight: bold; color: #198754;">{{ $stats['resolu'] ?? 0 }}</div>
            <small class="text-muted">Résolu</small>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-body">
        @if($tickets->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            @if(Auth::user()->isAdmin() || Auth::user()->isAgent())
                            <th>Client</th>
                            @endif
                            @if(Auth::user()->isAdmin() || Auth::user()->isAgent())
                            <th>Agent</th>
                            @endif
                            <th>Priorité</th>
                            <th>Statut</th>
                            <th>Créé</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                        <tr>
                            <td><strong>#{{ $ticket->id }}</strong></td>
                            <td>{{ $ticket->titre }}</td>
                            @if(Auth::user()->isAdmin() || Auth::user()->isAgent())
                            <td>{{ $ticket->user->name }}</td>
                            @endif
                            @if(Auth::user()->isAdmin() || Auth::user()->isAgent())
                            <td>
                                @if($ticket->agent)
                                    <span class="badge bg-info">{{ $ticket->agent->name }}</span>
                                @else
                                    <span class="badge bg-secondary">Non assigné</span>
                                @endif
                            </td>
                            @endif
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
                                <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-info" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(Auth::user()->isAdmin() || (Auth::user()->isAgent() && $ticket->agent_id == Auth::id()))
                                <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-sm btn-primary" title="Éditer">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @if(Auth::user()->isAdmin())
                                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?')" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> Aucun ticket
            </div>
        @endif
    </div>
</div>
@endsection
