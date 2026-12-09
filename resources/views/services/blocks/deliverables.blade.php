<section class="blk-deliv section section--primary" id="{{ $block['id'] }}">
    <div class="container">
        @isset($block['eyebrow'])<x-eyebrow tone="accent" data-reveal>{{ $block['eyebrow'] }}</x-eyebrow>@endisset
        <h2 class="blk-deliv__title" data-reveal>{{ $block['title_lead'] }}<br><span>{{ $block['title_strong'] }}</span></h2>
        @isset($block['body'])<p class="blk-deliv__body" data-reveal>{{ $block['body'] }}</p>@endisset
        <ul class="deliv-grid" role="list">
            @foreach ($block['cards'] as $card)
                <li class="deliv-card" tabindex="0" data-reveal>
                    <h3>{{ $card['title'] }}</h3>
                    <x-media class="deliv-card__art" :src="$card['image']" width="800" height="600" :alt="$card['title'].' illustration'" />
                    <p class="deliv-card__body">{{ $card['body'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
