@props(['items', 'eyebrow' => 'Good questions', 'title' => 'Things people ask us', 'tone' => 'tint', 'id' => 'faq'])
@if ($items->isNotEmpty())
<section {{ $attributes->merge(['class' => 'faq section section--'.$tone]) }} id="{{ $id }}" aria-labelledby="{{ $id }}-title">
    <div class="container container--faq">
        <x-eyebrow class="faq__eyebrow" data-reveal>{{ $eyebrow }}</x-eyebrow>
        <h2 class="display faq__title" id="{{ $id }}-title" data-reveal>{{ $title }}</h2>
        <div class="faq__list" data-accordion>
            @foreach ($items as $i => $faq)
                @php $qid = $id.'-q'.$i; @endphp
                <div class="faq__item" data-accordion-item>
                    <h3 class="faq__q">
                        <button type="button" aria-expanded="false" aria-controls="{{ $qid }}" id="{{ $qid }}-btn" data-accordion-trigger>
                            <span>{{ $faq->question }}</span>
                            <span class="faq__icon" aria-hidden="true"></span>
                        </button>
                    </h3>
                    <div class="faq__a" id="{{ $qid }}" role="region" aria-labelledby="{{ $qid }}-btn" data-accordion-panel hidden>
                        <div class="faq__a-inner"><p>{{ $faq->answer }}</p></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@php
    app(\App\Services\Seo::class)->addSchema([
        '@type' => 'FAQPage',
        'mainEntity' => $items->map(fn ($f) => ['@type' => 'Question', 'name' => $f->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer]])->all(),
    ]);
@endphp
@endif
