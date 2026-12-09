<section class="blk-intro section section--white" id="{{ $block['id'] }}">
    <div class="container">
        @isset($block['eyebrow'])<x-eyebrow tone="brand" data-reveal>{{ $block['eyebrow'] }}</x-eyebrow>@endisset
        <h2 class="display" data-reveal>{{ $block['title'] }}</h2>
        @foreach ($block['body'] as $p)<p class="blk-intro__body" data-reveal>{{ $p }}</p>@endforeach
        @isset($block['panel'])
            <div class="blk-intro__panel" data-reveal>
                <p>{{ $block['panel']['left'] }}</p>
                <p>{{ $block['panel']['right'] }}</p>
            </div>
        @endisset
    </div>
</section>
