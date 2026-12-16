@extends('admin.layout')
@section('content')
<h2>Contact Submissions <small>{{ $total }} total</small></h2>

@if(session('status'))<div class="flash">{{ session('status') }}</div>@endif

<form class="toolbar" method="GET">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name, mobile, email, address">
    <button class="btn btn-primary sm" style="margin:0">Search</button>
    @if(request('q'))<a class="btn btn-ghost sm" style="margin:0" href="{{ route('admin.contacts.index') }}">Clear</a>@endif
    <a class="btn btn-ghost sm grow" style="margin-top:0" href="{{ route('admin.contacts.export', request()->only('q')) }}">Export CSV</a>
</form>

<div class="tbl-wrap">
<table class="tbl">
    <thead><tr><th>#</th><th>Name</th><th>Mobile</th><th>Email</th><th>Address</th><th>Links</th><th>Date</th><th></th></tr></thead>
    <tbody>
    @forelse($contacts as $c)
        <tr>
            <td>{{ $c->id }}</td>
            <td><a href="{{ route('admin.contacts.show', $c) }}">{{ $c->name }}</a></td>
            <td>{{ $c->mobile }}</td>
            <td>{{ $c->email ?: '—' }}</td>
            <td>{{ \Illuminate\Support\Str::limit($c->address, 50) }}</td>
            <td>{{ count($c->urls ?? []) }}</td>
            <td>{{ $c->created_at->format('d M Y, h:i A') }}</td>
            <td>
                <form method="POST" action="{{ route('admin.contacts.destroy', $c) }}" onsubmit="return confirm('Delete this entry?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger sm" style="margin:0">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8">No submissions yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $contacts->links('pagination::bootstrap-4') }}
@endsection
