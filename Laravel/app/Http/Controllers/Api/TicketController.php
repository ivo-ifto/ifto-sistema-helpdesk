<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('user')->latest()->get();
        return response()->json($tickets);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'campus' => 'required|string',
            'priority' => 'nullable|string',
            'files.*' => 'nullable|file|max:10240',
        ]);

        $ticket = Ticket::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'campus' => $request->campus,
            'priority' => $request->priority ?? 'media',
            'protocol' => 'CH-' . date('Y') . '-' . strtoupper(Str::random(6)),
            'status' => 'aberto',
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('attachments');
                Attachment::create([
                    'ticket_id' => $ticket->id,
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientMimeType(),
                ]);
            }
        }

        return response()->json([
            'message' => 'Chamado criado com sucesso!',
            'ticket' => $ticket->load('attachments'),
        ], 201);
    }

    public function show(Ticket $ticket)
    {
        return response()->json($ticket->load(['user', 'attachments']));
    }
}
