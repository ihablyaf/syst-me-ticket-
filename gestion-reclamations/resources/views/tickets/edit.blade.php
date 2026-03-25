@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-edit"></i> Éditer le ticket #{{ $ticket->id }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre</label>
                        <input type="text" class="form-control" 
                               id="titre" value="{{ $ticket->titre }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" 
                                  id="description" rows="6" disabled>{{ $ticket->description }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="statut" class="form-label">Statut *</label>
                                <select class="form-control @error('statut') is-invalid @enderror" 
                                        id="statut" name="statut">
                                    <option value="en_attente" {{ $ticket->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                    <option value="en_cours" {{ $ticket->statut == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                    <option value="resolu" {{ $ticket->statut == 'resolu' ? 'selected' : '' }}>Résolu</option>
                                    <option value="rejete" {{ $ticket->statut == 'rejete' ? 'selected' : '' }}>Rejeté</option>
                                </select>
                                @error('statut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="priorite" class="form-label">Priorité *</label>
                                <select class="form-control @error('priorite') is-invalid @enderror" 
                                        id="priorite" name="priorite">
                                    <option value="basse" {{ $ticket->priorite == 'basse' ? 'selected' : '' }}>Basse</option>
                                    <option value="moyenne" {{ $ticket->priorite == 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                                    <option value="haute" {{ $ticket->priorite == 'haute' ? 'selected' : '' }}>Haute</option>
                                </select>
                                @error('priorite')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    @if(Auth::user()->isAdmin())
                    <div class="mb-3">
                        <label for="agent_id" class="form-label">Assigner à un agent</label>
                        <select class="form-control @error('agent_id') is-invalid @enderror" 
                                id="agent_id" name="agent_id">
                            <option value="">-- Non assigné --</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" {{ $ticket->agent_id == $agent->id ? 'selected' : '' }}>
                                    {{ $agent->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('agent_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                        <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
