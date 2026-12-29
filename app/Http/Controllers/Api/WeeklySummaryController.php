<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateWeeklySummaryJob;
use App\Models\WeeklySummary;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeeklySummaryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $summaries = WeeklySummary::where('user_id', $request->user()->id)
            ->orderByDesc('week_start_date')
            ->paginate(12);

        return response()->json($summaries);
    }

    public function latest(Request $request): JsonResponse
    {
        $summary = WeeklySummary::where('user_id', $request->user()->id)
            ->orderByDesc('week_start_date')
            ->first();

        if (! $summary) {
            return response()->json([
                'message' => 'Belum ada ringkasan mingguan yang dibuat.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'data' => $summary,
        ]);
    }

    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'week_start_date' => ['nullable', 'date'],
            'week_end_date' => ['nullable', 'date', 'after_or_equal:week_start_date'],
        ]);

        $timezone = config('app.timezone') === 'UTC' ? 'Asia/Jakarta' : config('app.timezone', 'Asia/Jakarta');

        $start = isset($validated['week_start_date'])
            ? Carbon::parse($validated['week_start_date'], $timezone)->toDateString()
            : now($timezone)->startOfWeek(Carbon::MONDAY)->toDateString();

        $end = isset($validated['week_end_date'])
            ? Carbon::parse($validated['week_end_date'], $timezone)->toDateString()
            : Carbon::parse($start, $timezone)->endOfWeek(Carbon::SUNDAY)->toDateString();

        GenerateWeeklySummaryJob::dispatchSync($request->user()->id, $start, $end);

        $summary = WeeklySummary::where('user_id', $request->user()->id)
            ->whereDate('week_start_date', $start)
            ->first();

        return response()->json([
            'message' => 'Ringkasan mingguan berhasil dibuat.',
            'data' => $summary,
        ], 201);
    }
    public function downloadPdf(Request $request, WeeklySummary $weeklySummary)
    {
        abort_unless($weeklySummary->user_id === $request->user()->id, 403, 'Unauthorized.');

        $pdf = Pdf::loadView('pdf.weekly-summary', [
            'summary' => $weeklySummary,
            'user' => $request->user(),
        ])->setPaper('a4', 'portrait');

        $filename = sprintf(
            'fintrace-weekly-%s-to-%s.pdf',
            $weeklySummary->week_start_date->format('Y-m-d'),
            $weeklySummary->week_end_date->format('Y-m-d')
        );

        return $pdf->download($filename);
    }
}