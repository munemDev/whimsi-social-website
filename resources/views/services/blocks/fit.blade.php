<section class="blk-fit section section--tint" id="{{ $block['id'] }}">
    <div class="container blk-fit__grid">
        <div>
            <h2 class="display-mixed blk-fit__title" data-reveal>{{ $block['title'] }}</h2>
            <p data-reveal>{{ $block['body'] }}</p>
        </div>
        <div class="checklist" data-reveal>
            <p class="eyebrow">{{ $block['checklist_title'] }}</p>
            <ul role="list">
                @foreach ($block['checklist'] as $item)<li><span class="checklist__box"><x-icon name="check" size="20" /></span>{{ $item }}</li>@endforeach
            </ul>
        </div>
    </div>
</section>
