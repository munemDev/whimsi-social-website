@props(['style' => 'inline', 'labels' => true])
@php
    $names = ['instagram' => 'Instagram', 'tiktok' => 'TikTok', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'linkedin' => 'LinkedIn'];
    $links = collect(brand('social'))->filter();
@endphp
<ul {{ $attributes->merge(['class' => 'social social--'.$style]) }} role="list">
    @foreach ($links as $key => $url)
        <li>
            <a href="{{ $url }}" @if($url !== '#') target="_blank" rel="noopener" @endif aria-label="{{ $names[$key] ?? ucfirst($key) }}">
                <x-icon :name="$key" :size="$style === 'circle' ? 17 : 17" />
                @if ($labels)<span>{{ $names[$key] ?? ucfirst($key) }}</span>@endif
            </a>
        </li>
    @endforeach
</ul>
