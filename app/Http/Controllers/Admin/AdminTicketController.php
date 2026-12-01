<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminTicketController extends Controller
{
    public function index(): View
    {
        $status = request()->query('status');
        abort_if($status && ! in_array($status, SupportTicket::STATUSES, true), 404);

        $tickets = SupportTicket::with('user')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        $counts = [];
        foreach (SupportTicket::STATUSES as $ticketStatus) {
            $counts[$ticketStatus] = SupportTicket::where('status', $ticketStatus)->count();
        }

        return view('admin.tickets.index', compact('tickets', 'counts', 'status'));
    }

    public function updateStatus(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', SupportTicket::STATUSES)],
        ]);

        $ticket->update(['status' => $validated['status']]);

        return redirect()->route('admin.tickets.index')->with('success', 'El estado del ticket se actualizó.');
    }
}
