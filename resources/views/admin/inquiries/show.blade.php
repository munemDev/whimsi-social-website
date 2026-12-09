@extends('admin.layout')
@section('title', $inquiry->fullName())
@section('content')
@php $i = $inquiry; $budgets = content('form.budgets'); @endphp
<p><a href="{{ route('admin.inquiries.index') }}">← All inquiries</a></p>
<h1>{{ $i->fullName() }} <span class="badge badge--{{ $i->status }}">{{ $statuses[$i->status] ?? $i->status }}</span></h1>
<div class="grid">
    <div class="card">
        <dl>
            <dt>Email</dt><dd><a href="mailto:{{ $i->email }}">{{ $i->email }}</a></dd>
            <dt>Phone</dt><dd>{{ $i->phone ?: '—' }}</dd>
            <dt>Company</dt><dd>{{ $i->company ?: '—' }}</dd>
            <dt>Website</dt><dd>@if($i->website)<a href="{{ $i->website }}" target="_blank" rel="noopener nofollow">{{ $i->website }}</a>@else — @endif</dd>
            <dt>Service</dt><dd>{{ $i->service ?: 'Not sure yet' }}</dd>
            <dt>Budget</dt><dd>{{ $budgets[$i->budget] ?? $i->budget }}</dd>
            <dt>Message</dt><dd style="white-space:pre-line">{{ $i->message ?: '—' }}</dd>
            <dt>Submitted from</dt><dd>/{{ ltrim($i->source_page, '/') }}</dd>
            <dt>Received</dt><dd>{{ $i->created_at->format('d M Y, H:i') }}</dd>
            <dt>Team email</dt><dd>{{ $i->admin_notified_at?->format('d M Y, H:i') ?? 'Not sent' }}</dd>
            <dt>Auto-reply</dt><dd>{{ $i->acknowledged_at?->format('d M Y, H:i') ?? 'Not sent' }}</dd>
            @if ($i->mail_error)<dt>Mail error</dt><dd class="err">{{ $i->mail_error }}</dd>@endif
            <dt>IP / device</dt><dd class="muted">{{ $i->ip_address }} · {{ \Illuminate\Support\Str::limit($i->user_agent, 90) }}</dd>
        </dl>
    </div>
    <div>
        <form class="card" method="POST" action="{{ route('admin.inquiries.update', $i) }}">
            @csrf @method('PATCH')
            <label for="status">Status</label>
            <select id="status" name="status">
                @foreach ($statuses as $key => $label)<option value="{{ $key }}" @selected($i->status === $key)>{{ $label }}</option>@endforeach
            </select>
            <label for="admin_notes" style="margin-top:14px">Private notes</label>
            <textarea id="admin_notes" name="admin_notes" rows="6">{{ old('admin_notes', $i->admin_notes) }}</textarea>
            <p style="margin:14px 0 0;display:flex;gap:10px;flex-wrap:wrap">
                <button class="btn" type="submit">Save</button>
                <a class="btn btn--ghost" href="mailto:{{ $i->email }}?subject={{ rawurlencode('Re: your inquiry to '.brand('name')) }}">Reply by email</a>
            </p>
        </form>
        <form method="POST" action="{{ route('admin.inquiries.destroy', $i) }}" style="margin-top:14px" onsubmit="return confirm('Delete this inquiry permanently?')">
            @csrf @method('DELETE')
            <button class="btn btn--danger" type="submit">Delete inquiry</button>
        </form>
    </div>
</div>
@endsection
