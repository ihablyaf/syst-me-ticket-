<?php
namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            $tickets = Ticket::with(['user', 'agent'])->orderBy('created_at', 'desc')->get();
        } elseif ($user->isAgent()) {
            $tickets = Ticket::where('agent_id', $user->id)
                            ->orWhereNull('agent_id')
                            ->with(['user', 'agent'])
                            ->orderBy('created_at', 'desc')
                            ->get();
        } else {
            $tickets = Ticket::where('user_id', $user->id)
                            ->with(['user', 'agent'])
                            ->orderBy('created_at', 'desc')
                            ->get();
        }
        
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'priorite' => 'required|in:basse,moyenne,haute'
        ]);

        $ticket = Ticket::create([
            'titre' => $validated['titre'],
            'description' => $validated['description'],
            'priorite' => $validated['priorite'],
            'user_id' => Auth::id(),
            'statut' => 'en_attente'
        ]);

        return redirect()->route('tickets.show', $ticket)
                        ->with('success', 'Ticket créé avec succès.');
    }

    public function show(Ticket $ticket)
    {
        $this->authorize('view', $ticket);
        
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $this->authorize('update', $ticket);
        
        $agents = User::where('role', 'agent')->get();
        return view('tickets.edit', compact('ticket', 'agents'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $this->authorize('update', $ticket);
        
        $validated = $request->validate([
            'statut' => 'sometimes|in:en_attente,en_cours,resolu,rejete',
            'agent_id' => 'nullable|exists:users,id',
            'priorite' => 'sometimes|in:basse,moyenne,haute'
        ]);

        $ticket->update($validated);

        return redirect()->route('tickets.show', $ticket)
                        ->with('success', 'Ticket mis à jour.');
    }

    public function destroy(Ticket $ticket)
    {
        $this->authorize('delete', $ticket);
        
        $ticket->delete();
        
        return redirect()->route('tickets.index')
                        ->with('success', 'Ticket supprimé.');
    }

    public function assign(Request $request, Ticket $ticket)
    {
        $ticket->update([
            'agent_id' => Auth::id(),
            'statut' => 'en_cours'
        ]);

        return back()->with('success', 'Ticket assigné avec succès.');
    }
}
