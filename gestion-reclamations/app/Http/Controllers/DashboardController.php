<?php
namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isAgent()) {
            return $this->agentDashboard();
        } else {
            $tickets = Ticket::where('user_id', $user->id)
                            ->orderBy('created_at', 'desc')
                            ->get();
            
            $stats = [
                'total' => $tickets->count(),
                'en_attente' => $tickets->where('statut', 'en_attente')->count(),
                'en_cours' => $tickets->where('statut', 'en_cours')->count(),
                'resolu' => $tickets->where('statut', 'resolu')->count()
            ];
            
            return view('tickets.index', compact('tickets', 'stats'));
        }
    }

    public function agentDashboard()
    {
        $user = Auth::user();
        
        $assignedTickets = Ticket::where('agent_id', $user->id)
                                 ->orderBy('created_at', 'desc')
                                 ->get();
        
        $availableTickets = Ticket::whereNull('agent_id')
                                  ->where('statut', 'en_attente')
                                  ->orderBy('created_at', 'desc')
                                  ->get();
        
        return view('agent.dashboard', compact('assignedTickets', 'availableTickets'));
    }
}
