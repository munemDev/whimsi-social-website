@php $tones = ['tint3', 'primary', 'tint1', 'deep']; @endphp
<section class="blk-steps section section--white" id="{{ $block['id'] }}">
    <div class="container">
        <x-eyebrow tone="brand" data-reveal>{{ $block['eyebrow'] }}</x-eyebrow>
        <h2 class="display" data-reveal>{{ $block['title'] }}</h2>
        <p class="blk-steps__body" data-reveal>{{ $block['body'] }}</p>
        <ol class="stack" role="list">
            @foreach ($block['steps'] as $i => $step)
                <li class="stack__card stack__card--{{ $tones[$i % 4] }}" style="--i: {{ $i }}">
                    <div class="stack__copy">
                        <span class="stack__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['body'] }}</p>
                    </div>
                    <div class="stack__art"><x-media :src="$step['image']" width="1000" height="760" :alt="'Step '.($i + 1).': '.$step['title']" /></div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
