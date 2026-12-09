<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'reportable_type' => ['required', 'string', 'in:chat_message,forum_thread,forum_post,match,user'],
            'reportable_id' => ['required', 'integer'],
            'reported_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'reason' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $report = Report::create([
            'reporter_id' => Auth::id(),
            'reported_user_id' => $validated['reported_user_id'] ?? null,
            'reportable_type' => $validated['reportable_type'],
            'reportable_id' => $validated['reportable_id'],
            'reason' => $validated['reason'],
            'details' => $validated['details'] ?? null,
            'status' => 'pending',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Reporte recibido. El equipo de moderación revisará la incidencia.',
            ]);
        }

        return back()->with('info', 'Reporte enviado al equipo de moderación.');
    }
}
