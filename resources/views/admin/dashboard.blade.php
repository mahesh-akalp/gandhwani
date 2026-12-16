@extends('admin.layout')
@section('heading', 'Dashboard')
@section('content')
<div class="stats">
    <div class="st"><small>Total entries</small><b>{{ $total }}</b></div>
    <div class="st" style="--c:#F28C28"><small>Applications</small><b>{{ $apply }}</b></div>
    <div class="st" style="--c:#1A4A80"><small>Contact messages</small><b>{{ $contact }}</b></div>
    <div class="st" style="--c:#1E9E5A"><small>Today</small><b>{{ $today }}</b></div>
    <div class="st" style="--c:#8E44AD"><small>Last 7 days</small><b>{{ $week }}</b></div>
</div>

<div class="grid2">
    <div class="card">
        <h3>Entries – last 7 days</h3>
        <div class="bars">
            @foreach($chart as $d)
                <div class="bar {{ $d['count'] ? '' : 'zero' }}" title="{{ $d['date'] }}: {{ $d['count'] }}">
                    <b>{{ $d['count'] }}</b>
                    <i style="height:{{ max(3, $d['count'] / $maxDay * 100) }}%"></i>
                    <span>{{ $d['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
    <div class="card">
        <h3>Top themes <small class="mut">(applications)</small></h3>
        @forelse($themes as $th)
            <div class="meter"><div><span style="all:unset">{{ \Illuminate\Support\Str::limit($th->theme, 34) }}</span><b>{{ $th->c }}</b></div>
                <span><i style="width:{{ $apply ? $th->c / $apply * 100 : 0 }}%"></i></span></div>
        @empty <p class="empty">No applications yet.</p> @endforelse

        @if($formats->count())
            <h3 style="margin-top:20px">Formats</h3>
            @foreach($formats as $f)
                <div class="meter"><div><span style="all:unset">{{ $f->format }}</span><b>{{ $f->c }}</b></div>
                    <span><i style="width:{{ $apply ? $f->c / $apply * 100 : 0 }}%;background:var(--saffron)"></i></span></div>
            @endforeach
        @endif
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
        <h3 style="margin:0">Recent entries</h3>
        <a class="btn btn-o btn-s" href="{{ route('admin.contacts.index') }}">View all</a>
    </div>
    <div class="tw" style="border:0">
        <table class="t">
            <tbody>
            @forelse($recent as $c)
                <tr>
                    <td><div class="who"><div class="av">{{ $c->initials }}</div>
                        <div><a href="{{ route('admin.contacts.show', $c) }}">{{ $c->name }}</a><small>{{ $c->mobile }}</small></div></div></td>
                    <td><span class="badge b-{{ $c->type }}">{{ $c->isApplication() ? 'Application' : 'Contact' }}</span></td>
                    <td class="mut clip">{{ $c->theme ?: \Illuminate\Support\Str::limit($c->address, 40) }}</td>
                    <td class="mut" style="white-space:nowrap">{{ $c->created_at->diffForHumans() }}</td>
                </tr>
            @empty <tr><td class="empty">No entries yet.</td></tr> @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
