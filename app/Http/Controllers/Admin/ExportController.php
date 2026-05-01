<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Services\Audit\AuditLogger;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function __construct(private readonly AuditLogger $audit)
    {
    }

    public function csv(): StreamedResponse
    {
        $filename = 'webcamp-candidats-' . today()->format('Y-m-d') . '.csv';

        $count = 0;
        $callback = function () use (&$count) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'id', 'slug', 'prenom', 'nom', 'email', 'phone',
                'university', 'study_level', 'status', 'votes_count',
                'created_at',
            ]);

            Candidate::query()
                ->where('status', Candidate::STATUS_VALIDATED)
                ->orderBy('id')
                ->chunk(500, function ($chunk) use ($handle, &$count) {
                    foreach ($chunk as $c) {
                        fputcsv($handle, [
                            $c->id,
                            $c->slug,
                            $c->first_name,
                            $c->last_name,
                            $c->email,
                            $c->phone,
                            $c->university,
                            $c->study_level,
                            $c->status,
                            $c->votes_count,
                            $c->created_at?->toIso8601String(),
                        ]);
                        $count++;
                    }
                });

            fclose($handle);
        };

        $this->audit->record('export.csv.generated', payload: ['expected_status' => 'validated']);

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv; charset=utf-8',
        ]);
    }
}
