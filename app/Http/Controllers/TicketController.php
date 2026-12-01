<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(): View
    {
        $tickets = $this->userTickets()->latest()->get();

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(): View
    {
        return view('tickets.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'category' => ['required', 'in:' . implode(',', SupportTicket::CATEGORIES)],
            'priority' => ['required', 'in:' . implode(',', SupportTicket::PRIORITIES)],
        ]);

        $ticket = $request->user()->supportTickets()->create($validated + ['status' => 'pending']);

        return redirect()->route('tickets.show', $ticket)->with('success', 'El ticket se creó correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(SupportTicket $ticket): View
    {
        $ticket = $this->ownedTicket($ticket);

        return view('tickets.show', compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(SupportTicket $ticket): View
    {
        $ticket = $this->ownedTicket($ticket);

        return view('tickets.edit', compact('ticket'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $ticket = $this->ownedTicket($ticket);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'category' => ['required', 'in:' . implode(',', SupportTicket::CATEGORIES)],
            'priority' => ['required', 'in:' . implode(',', SupportTicket::PRIORITIES)],
        ]);

        $ticket->update($validated);

        return redirect()->route('tickets.show', $ticket)->with('success', 'El ticket se actualizó correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(SupportTicket $ticket): RedirectResponse
    {
        $this->ownedTicket($ticket)->delete();

        return redirect()->route('tickets.index')->with('success', 'El ticket se eliminó correctamente.');
    }

    private function userTickets(): HasMany
    {
        return request()->user()->supportTickets();
    }

    private function ownedTicket(SupportTicket $ticket): SupportTicket
    {
        return $this->userTickets()->whereKey($ticket->getKey())->firstOrFail();
    }
}
