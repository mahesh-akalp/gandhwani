@extends('admin.layout')
@section('heading', 'Applications')
@section('content')

<form class="bar-tools" method="GET" action="{{ route('admin.applications.index') }}">
    <label>Search<input type="search" name="q" value="{{ request('q') }}" placeholder="Name, mobile, email, address" style="min-width:230px"></label>
    <label>Theme
        <select name="theme">
            <option value="">All themes</option>
            @foreach(config('contest.themes') as [$hi, $en])<option value="{{ $hi }}" @selected(request('theme') === $hi)>{{ \Illuminate\Support\Str::limit($hi, 30) }}</option>@endforeach
        </select>
    </label>
    <label>Format
        <select name="format">
            <option value="">All formats</option>
            @foreach(config('contest.formats') as [$ic, $en, $hi])<option value="{{ $en }}" @selected(request('format') === $en)>{{ $en }}</option>@endforeach
        </select>
    </label>
    <label>From<input type="date" name="from" value="{{ request('from') }}"></label>
    <label>To<input type="date" name="to" value="{{ request('to') }}"></label>
    <button class="btn btn-n">Filter</button>
    @if(request()->hasAny(['q', 'theme', 'format', 'from', 'to']))<a class="btn btn-o" href="{{ route('admin.applications.index') }}">Reset</a>@endif

    {{-- Export: ticked rows only, or everything matching the filters if nothing is ticked --}}
    <span class="grow" style="display:flex;gap:10px;align-items:center">
        <span class="sel-info" id="selInfo">Exports all {{ $applications->total() }} matching</span>
        <button class="btn btn-p" id="exportBtn" form="bulk" type="submit">⬇ Export CSV</button>
    </span>
</form>

{{-- empty GET form: ticked checkboxes + active filters attach to it --}}
<form id="bulk" method="GET" action="{{ route('admin.applications.export') }}">
    @foreach(request()->only('q', 'theme', 'format', 'from', 'to') as $k => $v)@if($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif @endforeach
</form>

<div class="tw">
<table class="t">
    <thead><tr>
        <th style="width:36px"><input type="checkbox" id="checkAll" aria-label="Select all on this page"></th>
        <th>Applicant</th><th>Theme</th><th>Format</th><th>Email</th><th>Address</th><th>Links</th><th>Submitted</th><th></th>
    </tr></thead>
    <tbody>
    @forelse($applications as $a)
        <tr>
            <td><input type="checkbox" class="rowchk" name="ids[]" value="{{ $a->id }}" form="bulk"></td>
            <td><div class="who"><div class="av">{{ $a->initials }}</div>
                <div><a href="{{ route('admin.applications.show', $a) }}">{{ $a->name }}</a><small>{{ $a->mobile }}</small></div></div></td>
            <td class="clip">{{ $a->theme }}</td>
            <td><span class="badge b-apply">{{ $a->format }}</span></td>
            <td class="mut">{{ $a->email ?: '—' }}</td>
            <td class="clip mut">{{ $a->address }}</td>
            <td>{{ count($a->urls ?? []) }}</td>
            <td class="mut" style="white-space:nowrap">{{ $a->created_at->format('d M Y') }}<small style="display:block">{{ $a->created_at->format('h:i A') }}</small></td>
            <td><div class="acts">
                <a class="btn btn-o btn-s" href="{{ route('admin.applications.show', $a) }}">View</a>
                <form method="POST" action="{{ route('admin.applications.destroy', $a) }}" onsubmit="return confirm('Delete this application permanently?')">
                    @csrf @method('DELETE')<button class="btn btn-d btn-s">Delete</button>
                </form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="9" class="empty" style="padding:30px;text-align:center">No applications found.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $applications->links('pagination::bootstrap-4') }}
@endsection

@push('scripts')
<script>
    const rows = () => [...document.querySelectorAll('.rowchk')];
    const info = document.getElementById('selInfo'), btn = document.getElementById('exportBtn');
    const total = {{ $applications->total() }};
    function refresh() {
        const n = rows().filter(r => r.checked).length;
        info.textContent = n ? n + ' selected' : 'Exports all ' + total + ' matching';
        btn.textContent = n ? '⬇ Export selected (' + n + ')' : '⬇ Export CSV';
    }
    document.getElementById('checkAll').addEventListener('change', e => { rows().forEach(r => r.checked = e.target.checked); refresh(); });
    rows().forEach(r => r.addEventListener('change', refresh));
</script>
@endpush
