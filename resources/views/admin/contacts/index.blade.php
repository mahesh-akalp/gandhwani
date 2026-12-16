@extends('admin.layout')
@section('heading', request('type') === 'apply' ? 'Applications' : (request('type') === 'contact' ? 'Contact messages' : 'All entries'))
@section('content')
@php $keep = request()->only('q', 'from', 'to'); @endphp

<div class="tabs">
    <a href="{{ route('admin.contacts.index', $keep) }}" class="{{ ! request('type') ? 'on' : '' }}">All <em>{{ $counts['all'] }}</em></a>
    <a href="{{ route('admin.contacts.index', $keep + ['type' => 'apply']) }}" class="{{ request('type') === 'apply' ? 'on' : '' }}">Applications <em>{{ $counts['apply'] }}</em></a>
    <a href="{{ route('admin.contacts.index', $keep + ['type' => 'contact']) }}" class="{{ request('type') === 'contact' ? 'on' : '' }}">Contact messages <em>{{ $counts['contact'] }}</em></a>
</div>

<form class="bar-tools" method="GET" action="{{ route('admin.contacts.index') }}">
    @if(request('type'))<input type="hidden" name="type" value="{{ request('type') }}">@endif
    <label>Search<input type="search" name="q" value="{{ request('q') }}" placeholder="Name, mobile, email, address, theme" style="min-width:260px"></label>
    <label>From<input type="date" name="from" value="{{ request('from') }}"></label>
    <label>To<input type="date" name="to" value="{{ request('to') }}"></label>
    <button class="btn btn-n">Filter</button>
    @if(request()->hasAny(['q', 'from', 'to']))<a class="btn btn-o" href="{{ route('admin.contacts.index', request()->only('type')) }}">Reset</a>@endif

    {{-- Export: ticked rows only, or everything matching the filters if nothing is ticked --}}
    <span class="grow" style="display:flex;gap:10px;align-items:center">
        <span class="sel-info" id="selInfo">Exports all {{ $contacts->total() }} matching</span>
        <button class="btn btn-p" id="exportBtn" form="bulk" type="submit">⬇ Export CSV</button>
    </span>
</form>

{{-- empty GET form that ticked checkboxes + active filters attach to --}}
<form id="bulk" method="GET" action="{{ route('admin.contacts.export') }}">
    @foreach(request()->only('type', 'q', 'from', 'to') as $k => $v)@if($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif @endforeach
</form>

<div class="tw">
<table class="t">
    <thead><tr>
        <th style="width:36px"><input type="checkbox" id="checkAll" aria-label="Select all on this page"></th>
        <th>Name</th><th>Type</th><th>Theme / Format</th><th>Email</th><th>Address</th><th>Links</th><th>Submitted</th><th></th>
    </tr></thead>
    <tbody>
    @forelse($contacts as $c)
        <tr>
            <td><input type="checkbox" class="rowchk" name="ids[]" value="{{ $c->id }}" form="bulk"></td>
            <td><div class="who"><div class="av">{{ $c->initials }}</div>
                <div><a href="{{ route('admin.contacts.show', $c) }}">{{ $c->name }}</a><small>{{ $c->mobile }}</small></div></div></td>
            <td><span class="badge b-{{ $c->type }}">{{ $c->isApplication() ? 'Application' : 'Contact' }}</span></td>
            <td class="clip">@if($c->theme){{ $c->theme }}<small class="mut" style="display:block">{{ $c->format }}</small>@else<span class="mut">—</span>@endif</td>
            <td class="mut">{{ $c->email ?: '—' }}</td>
            <td class="clip mut">{{ $c->address }}</td>
            <td>{{ count($c->urls ?? []) ?: '—' }}</td>
            <td class="mut" style="white-space:nowrap">{{ $c->created_at->format('d M Y') }}<small style="display:block">{{ $c->created_at->format('h:i A') }}</small></td>
            <td><div class="acts">
                <a class="btn btn-o btn-s" href="{{ route('admin.contacts.show', $c) }}">View</a>
                <form method="POST" action="{{ route('admin.contacts.destroy', $c) }}" onsubmit="return confirm('Delete this entry permanently?')">
                    @csrf @method('DELETE')<button class="btn btn-d btn-s">Delete</button>
                </form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="9" class="empty" style="padding:30px;text-align:center">No entries found.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $contacts->links('pagination::bootstrap-4') }}
@endsection

@push('scripts')
<script>
    const rows = () => [...document.querySelectorAll('.rowchk')];
    const info = document.getElementById('selInfo'), btn = document.getElementById('exportBtn');
    const total = {{ $contacts->total() }};
    function refresh() {
        const n = rows().filter(r => r.checked).length;
        info.textContent = n ? n + ' selected' : 'Exports all ' + total + ' matching';
        btn.textContent = n ? '⬇ Export selected (' + n + ')' : '⬇ Export CSV';
    }
    document.getElementById('checkAll').addEventListener('change', e => { rows().forEach(r => r.checked = e.target.checked); refresh(); });
    rows().forEach(r => r.addEventListener('change', refresh));
</script>
@endpush
