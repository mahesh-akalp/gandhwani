<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactAdminController extends Controller
{
    private function filtered(Request $request)
    {
        return Contact::query()
            ->when($request->q, function ($query, $q) {
                $query->where(fn ($w) => $w
                    ->where('name', 'like', "%{$q}%")
                    ->orWhere('mobile', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('address', 'like', "%{$q}%"));
            })
            ->latest();
    }

    public function index(Request $request)
    {
        return view('admin.contacts.index', [
            'contacts' => $this->filtered($request)->paginate(20)->withQueryString(),
            'total' => Contact::count(),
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

    public function export(Request $request)
    {
        $rows = $this->filtered($request)->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Hindi correctly
            fputcsv($out, ['ID', 'Name', 'Mobile', 'Address', 'Email', 'Links', 'Submitted At']);
            foreach ($rows as $c) {
                fputcsv($out, [$c->id, $c->name, $c->mobile, $c->address, $c->email,
                    implode(' | ', $c->urls ?? []), $c->created_at]);
            }
            fclose($out);
        }, 'contacts-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
