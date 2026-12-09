@php $tones = ['tint3', 'mid', 'deep']; @endphp
<section class="blk-cols section section--primary" id="{{ $block['id'] }}">
    <div class="container">
        <h2 class="display display--shadow blk-cols__title" data-reveal>{{ $block['title'] }}</h2>
        <div class="blk-cols__grid">
            @foreach ($block['columns'] as $i => $col)
                <article class="col-card col-card--{{ $tones[$i % 3] }}" data-reveal>
                    <h3>{{ $col['title'] }}</h3>
                    @foreach ($col['body'] as $p)<p>{{ $p }}</p>@endforeach
                </article>
            @endforeach
        </div>
    </div>
</section>
