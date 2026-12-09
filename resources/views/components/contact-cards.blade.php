@props(['layout' => 'stack'])
@php $c = brand('contact'); @endphp
<ul {{ $attributes->merge(['class' => 'contact-cards contact-cards--'.$layout]) }} role="list">
    <li class="contact-card">
        <span class="contact-card__icon"><x-icon name="phone" size="24" /></span>
        <div><h3>Phone</h3><a href="tel:{{ $c['phone_href'] }}">{{ $c['phone'] }}</a>@if($c['is_placeholder'])<x-placeholder-badge />@endif</div>
    </li>
    <li class="contact-card contact-card--tint">
        <span class="contact-card__icon"><x-icon name="mail" size="24" /></span>
        <div><h3>Email</h3><a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></div>
    </li>
    <li class="contact-card">
        <span class="contact-card__icon"><x-icon name="pin" size="24" /></span>
        <div><h3>Address</h3>
            @if ($c['map_url'])<a href="{{ $c['map_url'] }}" target="_blank" rel="noopener">@else<span>@endif
            {{ $c['address_line_1'] }}, {{ $c['address_line_2'] }}
            @if ($c['map_url'])</a>@else</span>@endif
            @if($c['is_placeholder'])<x-placeholder-badge />@endif
        </div>
    </li>
</ul>
