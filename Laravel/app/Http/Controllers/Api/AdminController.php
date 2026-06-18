<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function tickets(Request $request)
    {
        $q = Ticket::query()->with(['assignedTo', 'requester']);

        if ($request->filled('status')) $q->where('status', $request->query('status'));
        if ($request->filled('priority')) $q->where('priority', $request->query('priority'));
        if ($request->filled('from')) $q->whereDate('created_at', '>=', $request->query('from'));
        if ($request->filled('to')) $q->whereDate('created_at', '<=', $request->query('to'));

        return response()->json($q->orderBy('created_at', 'desc')->get());
    }

    public function users()
    {
        $users = User::select('id','name','email','role')->orderBy('name')->get();
        return response()->json($users);
    }

    public function updateTicket(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        //dd($ticket);
        // Accept both Portuguese and English status/priority values from the frontend
        // but store the values in English to match the model fields.
        $allowedStatuses = ['aberto','pendente','resolvido','fechado','open','in_progress','resolved','closed'];
        $allowedPriorities = ['alta','media','baixa','high','medium','low'];

        $validated = $request->validate([
            'status' => ['nullable', Rule::in($allowedStatuses)],
            'priority' => ['nullable', Rule::in($allowedPriorities)],
            'assigned_to' => ['nullable','integer','exists:users,id'],
        ]);

        // normalize Portuguese values to English storage values
        $statusMapToEnglish = [
            'aberto' => 'open',
            'pendente' => 'in_progress',
            'resolvido' => 'resolved',
            'fechado' => 'closed'
        ];
        $priorityMapToEnglish = [
            'alta' => 'high',
            'media' => 'medium',
            'baixa' => 'low'
        ];

        if (isset($validated['status']) && isset($statusMapToEnglish[$validated['status']])) {
            $validated['status'] = $statusMapToEnglish[$validated['status']];
        }
        if (isset($validated['priority']) && isset($priorityMapToEnglish[$validated['priority']])) {
            $validated['priority'] = $priorityMapToEnglish[$validated['priority']];
        }

        $data = array_filter($validated, fn($v) => $v !== null && $v !== '');
        $ticket->fill($data);
        $ticket->save();

        return response()->json(['message'=>'Ticket atualizado','ticket'=>$ticket]);
    }

    public function updateUserRole(Request $request, $id)
    {
        $auth = $request->user();
        if (! $auth || ($auth->role ?? '') !== 'tech') {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(['user','tech'])]
        ]);

        $user = User::findOrFail($id);
        $user->role = $validated['role'];
        $user->save();

        return response()->json(['message'=>'Role atualizada','user'=>$user]);
    }
}