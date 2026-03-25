<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_tickets' => Ticket::count(),
            'open_tickets' => Ticket::where('statut', 'en_attente')->count(),
            'resolved_tickets' => Ticket::where('statut', 'resolu')->count(),
            'agents' => User::where('role', 'agent')->count(),
            'clients' => User::where('role', 'client')->count()
        ];
        
        $recentTickets = Ticket::with(['user', 'agent'])
                               ->orderBy('created_at', 'desc')
                               ->take(10)
                               ->get();
        
        return view('admin.dashboard', compact('stats', 'recentTickets'));
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users', compact('users'));
    }

    public function deleteUser(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Impossible de supprimer un administrateur');
        }
        
        $user->delete();
        return back()->with('success', 'Utilisateur supprimé avec succès');
    }

    public function statistiques()
    {
        $ticketsParStatut = Ticket::selectRaw('statut, count(*) as total')
                                  ->groupBy('statut')
                                  ->get();
        
        $ticketsParMois = Ticket::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as mois, count(*) as total')
                                ->groupBy('mois')
                                ->orderBy('mois')
                                ->get();
        
        return view('admin.statistiques', compact('ticketsParStatut', 'ticketsParMois'));
    }
}
