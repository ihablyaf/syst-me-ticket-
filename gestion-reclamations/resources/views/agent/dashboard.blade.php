@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-headset"></i> Dashboard Agent</h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="stat-card text-center">
            <div class="stat-value">{{ $assignedTickets->count() }}</div>
            <small class="text-muted">Tickets assignés</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card text-center">
            <div class="stat-value">{{ $availableTickets->count() }}</div>
            <small class="text-muted">Tickets disponibles</small>
        </div>
    </div>
</div>

<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#assigned" role="tab">
            <i class="fas fa-tasks"></i> Mes Tickets ({{ $assignedTickets->count() }})
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#available" role="tab">
            <i class="fas fa-inbox"></i> Tickets Disponibles ({{ $availableTickets->count() }})
        </a>
    </li>
</ul>

<div class="tab-content">
    <!-- Mes Tickets -->
    <div class="tab-pane fade show active" id="assigned" role="tabpanel">
        <div class="card">
            <div class="card-body">
                @if($assignedTickets->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Titre</th>
                                    <th>Client</th>
                                    <th>Priorité</th>
                                    <th>Statut</th>
                                    <th>Assigné depuis</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assignedTickets as $ticket)
                                <tr>
                                    <td><strong>#{{ $ticket->id }}</strong></td>
                                    <td>{{ $ticket->titre }}</td>
                                    <td>{{ $ticket->user->name }}</td>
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
                                    <td>{{ $ticket->updated_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Voir
                                        </a>
                                        <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle"></i> Vous n'avez pas encore de tickets assignés
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tickets Disponibles -->
    <div class="tab-pane fade" id="available" role="tabpanel">
        <div class="card">
            <div class="card-body">
                @if($availableTickets->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Titre</th>
                                    <th>Client</th>
                                    <th>Priorité</th>
                                    <th>Créé depuis</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($availableTickets as $ticket)
                                <tr>
                                    <td><strong>#{{ $ticket->id }}</strong></td>
                                    <td>{{ $ticket->titre }}</td>
                                    <td>{{ $ticket->user->name }}</td>
                                    <td>
                                        @if($ticket->priorite == 'haute')
                                            <span class="badge bg-danger">{{ $ticket->priorite }}</span>
                                        @elseif($ticket->priorite == 'moyenne')
                                            <span class="badge bg-warning text-dark">{{ $ticket->priorite }}</span>
                                        @else
                                            <span class="badge bg-success">{{ $ticket->priorite }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $ticket->created_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Voir
                                        </a>
                                        <form method="POST" action="{{ route('agent.tickets.assign', $ticket) }}" style="display:inline-block;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-check"></i> Prendre
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle"></i> Aucun ticket disponible actuellement
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
