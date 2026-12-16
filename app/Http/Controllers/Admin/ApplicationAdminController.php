<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationAdminController extends Controller
{
    /** Shared filter: search, theme, format, date range and (optionally) ticked row ids. */
    private function filtered(Request $r)
    {
        return Application::query()
            ->when($r->q, function ($query, $q) {
                $query->where(fn ($w) => $w
                    ->where('name', 'like', "%{$q}%")
                    ->orWhere('mobile', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('address', 'like', "%{$q}%"));
            })
            ->when($r->theme, fn ($q, $v) => $q->where('theme', $v))
            ->when($r->format, fn ($q, $v) => $q->where('format', $v))
            ->when($r->from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($r->to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->when($r->ids, fn ($q, $ids) => $q->whereIn('id', array_map('intval', (array) $ids)))
            ->latest();
    }

    public function dashboard()
    {
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $perDay = Application::where('created_at', '>=', $days->first())
            ->get(['created_at'])
            ->groupBy(fn ($a) => $a->created_at->format('Y-m-d'))
            ->map->count();

        $chart = $days->map(fn ($d) => [
            'label' => $d->format('D'),
            'date'  => $d->format('d M'),
            'count' => $perDay[$d->format('Y-m-d')] ?? 0,
        ]);

        return view('admin.dashboard', [
            'total'   => Application::count(),
            'today'   => Application::whereDate('created_at', today())->count(),
            'week'    => $chart->sum('count'),
            'month'   => Application::where('created_at', '>=', now()->startOfMonth())->count(),
            'chart'   => $chart,
            'maxDay'  => max(1, $chart->max('count')),
            'themes'  => Application::selectRaw('theme, count(*) as c')->groupBy('theme')->orderByDesc('c')->limit(5)->get(),
            'formats' => Application::selectRaw('format, count(*) as c')->groupBy('format')->orderByDesc('c')->get(),
            'recent'  => Application::latest()->limit(8)->get(),
        ]);
    }

    public function index(Request $request)
    {
        return view('admin.applications.index', [
            'applications' => $this->filtered($request)->paginate(20)->withQueryString(),
        ]);
    }

    public function show(Application $application)
    {
        return view('admin.applications.show', compact('application'));
    }

    public function destroy(Application $application)
    {
        $application->delete();
        return redirect()->route('admin.applications.index')->with('status', 'Application deleted.');
    }

    /**
     * Export rules:
     *  - rows ticked in the table -> only those rows
     *  - nothing ticked           -> ALL rows matching the current filters (every page)
     */
    public function export(Request $request)
    {
        $query = $this->filtered($request);

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel displays Hindi correctly
            fputcsv($out, ['Name', 'Mobile', 'Email', 'Address', 'Theme', 'Format', 'Video Links', 'Submitted At']);
            foreach ($query->cursor() as $a) {
                fputcsv($out, [$a->name, $a->mobile, $a->email, $a->address,
                    $a->theme, $a->format, implode(' | ', $a->urls ?? []), $a->created_at]);
            }
            fclose($out);
        }, 'applications-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
