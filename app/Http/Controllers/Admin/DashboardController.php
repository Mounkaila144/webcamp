<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\WhatsAppHealthCheck;
use App\Models\Candidate;
use App\Models\Vote;
use App\Services\Audit\AuditLogger;
use App\Services\Settings\SettingsRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly SettingsRepository $settings,
        private readonly AuditLogger $audit,
    ) {
    }

    public function index(): View
    {
        $today     = today();
        $yesterday = $today->copy()->subDay();

        $stats = [
            'candidates_total'     => Candidate::count(),
            'candidates_pending'   => Candidate::where('status', Candidate::STATUS_PENDING)->count(),
            'candidates_validated' => Candidate::where('status', Candidate::STATUS_VALIDATED)->count(),
            'candidates_rejected'  => Candidate::where('status', Candidate::STATUS_REJECTED)->count(),
            'votes_today'          => Vote::where('status', Vote::STATUS_VALID)->whereDate('created_at', $today)->count(),
            'votes_yesterday'      => Vote::where('status', Vote::STATUS_VALID)->whereDate('created_at', $yesterday)->count(),
            'failed_jobs'          => DB::table('failed_jobs')->count(),
        ];

        $top = Candidate::query()
            ->where('status', Candidate::STATUS_VALIDATED)
            ->orderByDesc('votes_count')
            ->limit(5)
            ->get();

        $registrationsByDay = $this->registrationsForLast7Days();

        return view('admin.dashboard', [
            'stats'              => $stats,
            'top'                => $top,
            'registrationsByDay' => $registrationsByDay,
            'whatsappStatus'     => (string) $this->settings->get(WhatsAppHealthCheck::STATUS_KEY, 'unknown'),
            'registrationsOpen'  => (bool) $this->settings->get('registrations_open', true),
        ]);
    }

    public function toggleRegistrations(Request $request): RedirectResponse
    {
        $next = ! (bool) $this->settings->get('registrations_open', true);
        $this->settings->set('registrations_open', $next);

        $this->audit->record(
            $next ? 'settings.registrations_opened' : 'settings.registrations_closed',
            payload: ['registrations_open' => $next],
        );

        return redirect()
            ->route('admin.dashboard')
            ->with('status', $next ? 'Inscriptions rouvertes.' : 'Inscriptions fermées.');
    }

    /**
     * @return array<int, array{date: string, count: int}>
     */
    private function registrationsForLast7Days(): array
    {
        $start = today()->subDays(6);

        $rows = Candidate::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as count')
            ->groupBy('day')
            ->pluck('count', 'day');

        $output = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $start->copy()->addDays($i)->toDateString();
            $output[] = [
                'date'  => $date,
                'count' => (int) ($rows[$date] ?? 0),
            ];
        }

        return $output;
    }
}
