@extends('admin.layout')
@section('heading', 'Entry #' . $contact->id)
@section('content')
@php $digits = preg_replace('/\D/', '', $contact->mobile); $wa = strlen($digits) === 10 ? '91' . $digits : $digits; @endphp
<p><a href="{{ route('admin.contacts.index') }}">← Back to entries</a></p>

<div class="detail">
    <div class="card">
        <div class="prof">
            <div class="av">{{ $contact->initials }}</div>
            <div>
                <h2 style="font-size:1.35rem">{{ $contact->name }}</h2>
                <span class="badge b-{{ $contact->type }}">{{ $contact->isApplication() ? 'Application' : 'Contact message' }}</span>
            </div>
        </div>
        <dl class="kv">
            <dt>Mobile</dt><dd>{{ $contact->mobile }}</dd>
            <dt>Email</dt><dd>{{ $contact->email ?: '—' }}</dd>
            <dt>Address</dt><dd>{!! nl2br(e($contact->address)) !!}</dd>
            @if($contact->isApplication())
                <dt>Theme</dt><dd>{{ $contact->theme }}</dd>
                <dt>Format</dt><dd>{{ $contact->format }}</dd>
            @endif
            <dt>Submitted</dt><dd>{{ $contact->created_at->format('d M Y, h:i A') }} <span class="mut">({{ $contact->created_at->diffForHumans() }})</span></dd>
            <dt>IP address</dt><dd class="mut">{{ $contact->ip_address }}</dd>
        </dl>
    </div>

    <div style="display:grid;gap:20px">
        <div class="card">
            <h3>{{ $contact->isApplication() ? 'Video links' : 'Links' }}</h3>
            <div class="links">
                @forelse($contact->urls ?? [] as $u)
                    <a href="{{ $u }}" target="_blank" rel="noopener noreferrer">🔗 {{ $u }}</a>
                @empty <p class="empty">No links added.</p> @endforelse
            </div>
        </div>
        <div class="card">
            <h3>Actions</h3>
            <div style="display:grid;gap:8px">
                <a class="btn btn-n" href="tel:{{ $contact->mobile }}">📞 Call</a>
                <a class="btn btn-p" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">💬 WhatsApp</a>
                @if($contact->email)<a class="btn btn-o" href="mailto:{{ $contact->email }}">✉️ Email</a>@endif
                <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" onsubmit="return confirm('Delete this entry permanently?')">
                    @csrf @method('DELETE')<button class="btn btn-d" style="width:100%;justify-content:center">🗑 Delete entry</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
