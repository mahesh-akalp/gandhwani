<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactAdminController extends Controller
{
    /** Shared filter: type tab, search, date range, and (optionally) ticked row ids. */
    private function filtered(Request $r)
    {
        return Contact::query()
            ->when(in_array($r->type, ['apply', 'contact'], true), fn ($q) => $q->where('type', $r->type))
            ->when($r->q, function ($query, $q) {
                $query->where(fn ($w) => $w
                    ->where('name', 'like', "%{$q}%")
                    ->orWhere('mobile', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('address', 'like', "%{$q}%")
                    ->orWhere('theme', 'like', "%{$q}%"));
            })
            ->when($r->from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($r->to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->when($r->ids, fn ($q, $ids) => $q->whereIn('id', array_map('intval', (array) $ids)))
            ->latest();
    }

    public function dashboard()
    {
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $perDay = Contact::where('created_at', '>=', $days->first())
            ->get(['created_at'])->groupBy(fn ($c) => $c->created_at->format('Y-m-d'))->map->count();

        $chart = $days->map(fn ($d) => ['label' => $d->format('D'), 'date' => $d->format('d M'), 'count' => $perDay[$d->format('Y-m-d')] ?? 0]);

        return view('admin.dashboard', [
            'total'    => Contact::count(),
            'apply'    => Contact::where('type', 'apply')->count(),
            'contact'  => Contact::where('type', 'contact')->count(),
            'today'    => Contact::whereDate('created_at', today())->count(),
            'week'     => $chart->sum('count'),
            'chart'    => $chart,
            'maxDay'   => max(1, $chart->max('count')),
            'themes'   => Contact::where('type', 'apply')->whereNotNull('theme')
                            ->selectRaw('theme, count(*) as c')->groupBy('theme')->orderByDesc('c')->limit(5)->get(),
            'formats'  => Contact::where('type', 'apply')->whereNotNull('format')
                            ->selectRaw('format, count(*) as c')->groupBy('format')->orderByDesc('c')->get(),
            'recent'   => Contact::latest()->limit(8)->get(),
        ]);
    }

    public function index(Request $request)
    {
        return view('admin.contacts.index', [
            'contacts' => $this->filtered($request)->paginate(20)->withQueryString(),
            'counts'   => ['all' => Contact::count(), 'apply' => Contact::where('type', 'apply')->count(), 'contact' => Contact::where('type', 'contact')->count()],
        ]);
    }

    public function show(Contact $contact)
    {
        return view('admin.contacts.show', compact('contact'));
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('status', 'Entry deleted.');
    }

    /**
     * Export rules:
     *  - rows ticked in the table  -> only those rows
     *  - nothing ticked            -> ALL rows matching the current tab/search/dates (every page, not just page 1)
     */
    public function export(Request $request)
    {
        $query = $this->filtered($request);

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Hindi correctly
            fputcsv($out, ['ID', 'Type', 'Name', 'Mobile', 'Email', 'Address', 'Theme', 'Format', 'Links', 'Submitted At']);
            foreach ($query->cursor() as $c) {
                fputcsv($out, [$c->id, $c->type === 'apply' ? 'Application' : 'Contact', $c->name, $c->mobile, $c->email,
                    $c->address, $c->theme, $c->format, implode(' | ', $c->urls ?? []), $c->created_at]);
            }
            fclose($out);
        }, 'entries-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
