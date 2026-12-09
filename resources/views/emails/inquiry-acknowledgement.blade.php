<x-mail-shell title="Thanks for reaching out">
<p style="margin:0 0 16px;">Hi {{ $inquiry->first_name }},</p>
<p style="margin:0 0 16px;">Thanks for getting in touch with {{ brand('name') }}. We have your message and a senior strategist will reply within one business day.</p>
<p style="margin:0 0 16px;">In the meantime, you can browse our <a href="{{ route('work.index') }}" style="color:{{ brand('colors.primary') }};">work</a> or <a href="{{ route('services.index') }}" style="color:{{ brand('colors.primary') }};">services</a>.</p>
<p style="margin:0;">Talk soon,<br>The {{ brand('name') }} team</p>
<p style="margin:24px 0 0;font-size:12px;color:#666;">You received this because this address was submitted on our contact form. If that wasn't you, you can ignore this email.</p>
</x-mail-shell>
