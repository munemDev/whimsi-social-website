@extends('admin.layout')
@section('title', 'Inquiries')
@section('content')
@php $budgets = content('form.budgets'); @endphp
<div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:8px">
    <h1 style="margin:0">Inquiries <span class="muted">({{ $counts->sum() }})</span></h1>
    <a class="btn btn--ghost" style="margin-left:auto" href="{{ route('admin.inquiries.export', request()->only('status', 'q')) }}">Export CSV</a>
</div>

<div class="chips">
    <a class="chip {{ request('status') ? '' : 'on' }}" href="{{ route('admin.inquiries.index', request()->only('q')) }}">All {{ $counts->sum() }}</a>
    @foreach ($statuses as $key => $label)
        <a class="chip {{ request('status') === $key ? 'on' : '' }}" href="{{ route('admin.inquiries.index', ['status' => $key] + request()->only('q')) }}">{{ $label }} {{ $counts[$key] ?? 0 }}</a>
    @endforeach
</div>

<form class="tools" method="GET">
    @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name, email, company, message" aria-label="Search">
    <button class="btn btn--ghost" type="submit">Search</button>
</form>

<table>
    <thead><tr><th>Received</th><th>Name</th><th>Email</th><th>Company</th><th>Budget</th><th>Status</th></tr></thead>
    <tbody>
    @forelse ($inquiries as $i)
        <tr class="{{ $i->read_at ? '' : 'unread' }}">
            <td class="muted">{{ $i->created_at->format('d M Y, H:i') }}</td>
            <td><a href="{{ route('admin.inquiries.show', $i) }}">{{ $i->fullName() }}</a></td>
            <td>{{ $i->email }}</td>
            <td>{{ $i->company ?: '—' }}</td>
            <td>{{ $budgets[$i->budget] ?? $i->budget }}</td>
            <td><span class="badge badge--{{ $i->status }}">{{ $statuses[$i->status] ?? $i->status }}</span>@if($i->mail_error) <span class="muted" title="{{ $i->mail_error }}">⚠ mail</span>@endif</td>
        </tr>
    @empty
        <tr><td colspan="6" class="muted">No inquiries yet.</td></tr>
    @endforelse
    </tbody>
</table>

@if ($inquiries->hasPages())
<div class="pager tools">
    @if ($inquiries->previousPageUrl())<a class="btn btn--ghost" href="{{ $inquiries->previousPageUrl() }}">← Newer</a>@endif
    <span class="muted" style="align-self:center">Page {{ $inquiries->currentPage() }} of {{ $inquiries->lastPage() }}</span>
    @if ($inquiries->nextPageUrl())<a class="btn btn--ghost" href="{{ $inquiries->nextPageUrl() }}">Older →</a>@endif
</div>
@endif
@endsection
