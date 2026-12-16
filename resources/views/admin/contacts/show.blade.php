@extends('admin.layout')
@section('content')
<p><a href="{{ route('admin.contacts.index') }}">← Back to list</a></p>
<h2>{{ $contact->name }}</h2>
<dl class="dl" style="max-width:760px">
    <dt>Mobile</dt><dd><a href="tel:{{ $contact->mobile }}">{{ $contact->mobile }}</a></dd>
    <dt>Email</dt><dd>{{ $contact->email ?: '—' }}</dd>
    <dt>Address</dt><dd>{!! nl2br(e($contact->address)) !!}</dd>
    <dt>Links</dt>
    <dd>
        @forelse($contact->urls ?? [] as $u)
            <div><a href="{{ $u }}" target="_blank" rel="noopener noreferrer">{{ $u }}</a></div>
        @empty — @endforelse
    </dd>
    <dt>Submitted</dt><dd>{{ $contact->created_at->format('d M Y, h:i A') }}</dd>
    <dt>IP address</dt><dd>{{ $contact->ip_address }}</dd>
</dl>
