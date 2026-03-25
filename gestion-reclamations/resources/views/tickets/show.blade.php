@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h4><i class="fas fa-ticket-alt"></i> Ticket #{{ $ticket->id }} - {{ $ticket->titre }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">Créateur</label>
                            <p class="lead">{{ $ticket->user->name }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">Agent assigné</label>
                            <p class="lead">
                                @if($ticket->agent)
                                    <span class="badge bg-info">{{ $ticket->agent->name }}</span>
                                @else
                                    <span class="badge bg-secondary">Non assigné</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label text-muted">Priorité</label>
                            <p class="lead">
                                @if($ticket->priorite == 'haute')
                                    <span class="badge bg-danger">{{ $ticket->priorite }}</span>
                                @elseif($ticket->priorite == 'moyenne')
                                    <span class="badge bg-warning text-dark">{{ $ticket->priorite }}</span>
                                @else
                                    <span class="badge bg-success">{{ $ticket->priorite }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label text-muted">Statut</label>
                            <p class="lead">
                                @if($ticket->statut == 'en_attente')
                                    <span class="badge bg-secondary">En attente</span>
                                @elseif($ticket->statut == 'en_cours')
                                    <span class="badge bg-info">En cours</span>
                                @elseif($ticket->statut == 'resolu')
                                    <span class="badge bg-success">Résolu</span>
                                @else
                                    <span class="badge bg-danger">Rejeté</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label text-muted">Créé le</label>
                            <p class="lead">{{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="mb-4">
                    <label class="form-label text-muted"><strong>Description</strong></label>
                    <p style="white-space: pre-wrap; line-height: 1.6;">{{ $ticket->description }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-tasks"></i> Actions</h5>
            </div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('tickets.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>

                @if(Auth::user()->isAdmin() || (Auth::user()->isAgent() && $ticket->agent_id == Auth::id()))
                <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Éditer
                </a>
                @endif

                @if(Auth::user()->isAgent() && !$ticket->agent_id)
                <form method="POST" action="{{ route('agent.tickets.assign', $ticket) }}">
                    @csrf
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-check"></i> S'assigner et commencer
                    </button>
                </form>
                @endif

                @if(Auth::user()->isAdmin())
                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Êtes-vous sûr ?')">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
