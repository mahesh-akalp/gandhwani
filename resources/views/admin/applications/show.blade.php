@extends('admin.layout')
@section('heading', 'Application #' . $application->id)
@section('content')
@php $digits = preg_replace('/\D/', '', $application->mobile); $wa = strlen($digits) === 10 ? '91' . $digits : $digits; @endphp
<p><a href="{{ route('admin.applications.index') }}">← Back to applications</a></p>

<div class="detail">
    <div class="card">
        <div class="prof">
            <div class="av">{{ $application->initials }}</div>
            <div>
                <h2 style="font-size:1.35rem">{{ $application->name }}</h2>
                <span class="badge b-apply">{{ $application->format }}</span>
            </div>
        </div>
        <dl class="kv">
            <dt>Theme</dt><dd>{{ $application->theme }}</dd>
            <dt>Format</dt><dd>{{ $application->format }}</dd>
            <dt>Mobile</dt><dd>{{ $application->mobile }}</dd>
            <dt>Email</dt><dd>{{ $application->email ?: '—' }}</dd>
            <dt>Address</dt><dd>{!! nl2br(e($application->address)) !!}</dd>
            <dt>Submitted</dt><dd>{{ $application->created_at->format('d M Y, h:i A') }} <span class="mut">({{ $application->created_at->diffForHumans() }})</span></dd>
            <dt>IP address</dt><dd class="mut">{{ $application->ip_address }}</dd>
        </dl>
    </div>

    <div style="display:grid;gap:20px">
        <div class="card">
            <h3>Video links</h3>
            <div class="links">
                @foreach($application->urls ?? [] as $u)
                    <a href="{{ $u }}" target="_blank" rel="noopener noreferrer">🔗 {{ $u }}</a>
                @endforeach
            </div>
        </div>
        <div class="card">
            <h3>Actions</h3>
            <div style="display:grid;gap:8px">
                <a class="btn btn-n" href="tel:{{ $application->mobile }}">📞 Call</a>
                <a class="btn btn-p" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">💬 WhatsApp</a>
                @if($application->email)<a class="btn btn-o" href="mailto:{{ $application->email }}">✉️ Email</a>@endif
                <form method="POST" action="{{ route('admin.applications.destroy', $application) }}" onsubmit="return confirm('Delete this application permanently?')">
                    @csrf @method('DELETE')<button class="btn btn-d" style="width:100%;justify-content:center">🗑 Delete application</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
