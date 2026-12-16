@extends('admin.layout')
@section('heading', 'Dashboard')
@section('content')
<div class="stats" style="grid-template-columns:repeat(4,1fr)">
    <div class="st"><small>Total applications</small><b>{{ $total }}</b></div>
    <div class="st" style="--c:#1E9E5A"><small>Today</small><b>{{ $today }}</b></div>
    <div class="st" style="--c:#8E44AD"><small>Last 7 days</small><b>{{ $week }}</b></div>
    <div class="st" style="--c:#1A4A80"><small>This month</small><b>{{ $month }}</b></div>
</div>

<div class="grid2">
    <div class="card">
        <h3>Applications – last 7 days</h3>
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
        <h3>Top themes</h3>
        @forelse($themes as $th)
            <div class="meter"><div><em style="font-style:normal">{{ \Illuminate\Support\Str::limit($th->theme, 34) }}</em><b>{{ $th->c }}</b></div>
                <span><i style="width:{{ $total ? $th->c / $total * 100 : 0 }}%"></i></span></div>
        @empty <p class="empty">No applications yet.</p> @endforelse

        @if($formats->count())
            <h3 style="margin-top:20px">Formats</h3>
            @foreach($formats as $f)
                <div class="meter"><div><em style="font-style:normal">{{ $f->format }}</em><b>{{ $f->c }}</b></div>
                    <span><i style="width:{{ $total ? $f->c / $total * 100 : 0 }}%;background:var(--saffron)"></i></span></div>
            @endforeach
        @endif
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
        <h3 style="margin:0">Recent applications</h3>
        <a class="btn btn-o btn-s" href="{{ route('admin.applications.index') }}">View all</a>
    </div>
    <div class="tw" style="border:0">
        <table class="t">
            <tbody>
            @forelse($recent as $a)
                <tr>
                    <td><div class="who"><div class="av">{{ $a->initials }}</div>
                        <div><a href="{{ route('admin.applications.show', $a) }}">{{ $a->name }}</a><small>{{ $a->mobile }}</small></div></div></td>
                    <td class="mut clip">{{ $a->theme }}</td>
                    <td><span class="badge b-apply">{{ $a->format }}</span></td>
                    <td class="mut" style="white-space:nowrap">{{ $a->created_at->diffForHumans() }}</td>
                </tr>
            @empty <tr><td class="empty">No applications yet.</td></tr> @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
