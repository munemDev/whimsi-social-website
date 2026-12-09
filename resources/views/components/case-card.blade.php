@props(['study', 'index' => 0])
@php $tones = ['primary', 'deep', 'light', 'deep', 'primary', 'deep', 'light']; $tone = $tones[$index % count($tones)]; @endphp
<article {{ $attributes->merge(['class' => 'case-card case-card--'.$tone]) }}>
    <a href="{{ route('work.show', $study) }}" class="case-card__link" aria-label="{{ $study->client_name }} — {{ $study->card_metric_value }} {{ $study->card_metric_label }}">
        <x-media class="case-card__bg" :src="$study->card_image" width="600" height="900" alt="" :label="$study->slug.'-card'" />
        <span class="case-card__tag">{{ $study->category_tag }}</span>
        <h3 class="case-card__metric">
            <span>{{ $study->card_metric_value }}</span>
            {{ $study->card_metric_label }}
        </h3>
        <span class="case-card__foot">
            <span class="case-card__logo"><x-media :src="$study->logo" width="160" height="160" :alt="$study->client_name.' logo'" fit="contain" :label="'logo'" /></span>
            <span class="case-card__go"><x-icon name="arrow-up-right" size="22" /></span>
        </span>
        @if ($study->is_concept)<x-concept-badge class="case-card__concept" />@endif
    </a>
</article>
