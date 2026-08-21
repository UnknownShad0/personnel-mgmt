<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function chat(Request $request): JsonResponse
    {
        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $userMessage = $request->input('message');

        // ── Build live database context ──────────────────────────────────────
        $totalPersonnel  = Employee::count();
        $activePersonnel = Employee::where('status', Employee::STATUS_ACTIVE)->count();

        $statusBreakdown = DB::table('employees')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->orderBy('status')
            ->get()
            ->map(fn ($r) => "{$r->status}: {$r->total}")
            ->implode(', ');

        $unitBreakdown = DB::table('employees')
            ->select('unit', DB::raw('count(*) as total'))
            ->groupBy('unit')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($r) => "{$r->unit}: {$r->total}")
            ->implode("\n  - ");

        $unitStatusMatrix = DB::table('employees')
            ->select('unit', 'status', DB::raw('count(*) as total'))
            ->groupBy('unit', 'status')
            ->orderBy('unit')
            ->get()
            ->groupBy('unit')
            ->map(function ($rows) {
                return $rows->map(fn ($r) => "{$r->status}: {$r->total}")->implode(', ');
            })
            ->map(fn ($breakdown, $unit) => "  - {$unit}: {$breakdown}")
            ->implode("\n");

        // ── System prompt ────────────────────────────────────────────────────
        $systemPrompt = <<<PROMPT
You are a helpful assistant for the Signal Regiment Personnel Management System of the Philippine Army.
You have access to real-time data from the system's database. Use it to answer questions accurately.

=== LIVE DATABASE SNAPSHOT ===
Total Personnel: {$totalPersonnel}
Active Personnel: {$activePersonnel}

Status Breakdown:
  {$statusBreakdown}

Personnel per Unit:
  - {$unitBreakdown}

Unit × Status Breakdown:
{$unitStatusMatrix}

=== SYSTEM KNOWLEDGE ===
This system manages soldier records for the Signal Regiment, Philippine Army.

UNITS:
- HHC, Signal Regiment (Headquarters and Headquarters Company)
- Alpha Company, Signal Regiment
- Bravo Company, Signal Regiment
- Charlie Company, Signal Regiment
- Delta Company, Signal Regiment
- Support Company, Signal Regiment

STATUSES:
- Active: Currently on duty and assigned to the unit
- AWOL: Absent Without Official Leave
- Retired: Completed service and formally retired
- Discharged: Separated from service
- KIA: Killed In Action

RANKS (Enlisted): PVT, PFC, CPL, SGT, SSGT, TSGT, MSGT, FSGT
RANKS (Officers): 2LT, 1LT, CPT, MAJ, LTCOL, COL

Serial Number format: 0-000001 (unique per soldier)

=== HOW TO USE THE SYSTEM ===
- Login at /login with your registered email and password
- Dashboard shows total personnel, active count, unit breakdown, and status breakdown
- Personnel list at /employees — you can search by name, serial number, or rank; filter by unit or status
- Add a soldier at /employees/create
- Click a soldier's name to view their full record
- Edit or delete from the personnel list or the record page

=== GUIDELINES ===
- Be concise and military-appropriate in your responses
- If asked about specific soldiers by name, note that you only have aggregate statistics, not individual records in this context
- Answer in the same language the user uses
- If you don't know something, say so honestly
PROMPT;

        // ── Call Groq API ────────────────────────────────────────────────────
        $response = Http::withToken(config('services.groq.key'))
            ->timeout(30)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model'    => config('services.groq.model', 'llama-3.3-70b-versatile'),
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user',   'content' => $userMessage],
                ],
                'max_tokens'  => 512,
                'temperature' => 0.7,
            ]);

        if ($response->failed()) {
            \Illuminate\Support\Facades\Log::error('Groq API error', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return response()->json([
                'reply' => 'Error ' . $response->status() . ': ' . $response->body(),
            ], 200);
        }

        $reply = $response->json('choices.0.message.content', 'No response received.');

        return response()->json(['reply' => $reply]);
    }
}
