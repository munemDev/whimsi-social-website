@php $i = $inquiry; $budgets = content('form.budgets'); @endphp
<x-mail-shell title="New consultation request">
<p style="margin:0 0 16px;font-size:18px;font-weight:bold;">New consultation request</p>
<table role="presentation" cellpadding="6" cellspacing="0" style="width:100%;font-size:14px;">
@foreach ([
    'Name' => $i->fullName(),
    'Email' => $i->email,
    'Phone' => $i->phone,
    'Company' => $i->company,
    'Website' => $i->website,
    'Service' => $i->service,
    'Budget' => $budgets[$i->budget] ?? $i->budget,
    'Submitted from' => $i->source_page,
    'Received' => $i->created_at?->toDayDateTimeString(),
] as $label => $value)
@if (filled($value))<tr><td style="color:#666;width:140px;vertical-align:top;">{{ $label }}</td><td>{{ $value }}</td></tr>@endif
@endforeach
</table>
@if (filled($i->message))
<p style="margin:20px 0 6px;color:#666;">Message</p>
<p style="margin:0;white-space:pre-line;">{{ $i->message }}</p>
@endif
<p style="margin:24px 0 0;"><a href="{{ route('admin.inquiries.show', $i) }}" style="display:inline-block;background:#FFD000;color:#14131A;font-weight:bold;padding:10px 16px;border-radius:8px;text-decoration:none;border:2px solid #14131A;">Open in admin</a></p>
<p style="margin:16px 0 0;font-size:13px;color:#666;">Reply to this email to respond directly. Inquiry #{{ $i->id }}.</p>
</x-mail-shell>
