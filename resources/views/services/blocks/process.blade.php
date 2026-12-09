@php $withImages = collect($block['steps'])->contains(fn ($s) => isset($s['image'])); @endphp
<section class="blk-process section section--white" id="{{ $block['id'] }}">
    <div class="container">
        @isset($block['eyebrow'])<x-eyebrow tone="brand" data-reveal>{{ $block['eyebrow'] }}</x-eyebrow>@endisset
        <h2 class="display" data-reveal>{{ $block['title'] }}</h2>
        @isset($block['body'])<p class="blk-process__body" data-reveal>{{ $block['body'] }}</p>@endisset
        @if ($withImages)
            <ol class="rows" role="list">
                @foreach ($block['steps'] as $i => $step)
                    <li class="row-item @if($i % 2) row-item--flip @endif" data-reveal>
                        <div class="row-item__copy">
                            <span class="stack__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['body'] }}</p>
                        </div>
                        <div class="row-item__art"><x-media :src="$step['image']" width="1000" height="760" :alt="'Step '.($i + 1).': '.$step['title']" /></div>
                    </li>
                @endforeach
            </ol>
        @else
            <ol class="num-cards" role="list">
                @foreach ($block['steps'] as $i => $step)
                    <li class="num-card" data-reveal>
                        <span class="stack__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['body'] }}</p>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>
</section>
