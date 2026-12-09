<section class="blk-feature section section--deep" id="{{ $block['id'] }}">
    <div class="container blk-feature__grid">
        <div>
            <x-eyebrow tone="accent" data-reveal>{{ $block['eyebrow'] }}</x-eyebrow>
            <h2 class="display display--shadow" data-reveal>{{ $block['title'] }}</h2>
            @foreach ($block['body'] as $p)<p class="blk-feature__body" data-reveal>{{ $p }}</p>@endforeach
        </div>
        <div class="blk-feature__art" data-reveal><x-media :src="$block['image']" width="1000" height="1000" :alt="$block['title'].' illustration'" /></div>
    </div>
</section>
