@php $uid = $block['id']; @endphp
<section class="blk-tabs section section--white" id="{{ $uid }}" data-tabs>
    <div class="container">
        <x-eyebrow tone="brand" data-reveal>{{ $block['eyebrow'] }}</x-eyebrow>
        <h2 class="display" data-reveal>{{ $block['title'] }}</h2>
        <div class="blk-tabs__list" role="tablist" aria-label="{{ $block['title'] }}">
            @foreach ($block['tabs'] as $i => $tab)
                <button type="button" role="tab" class="blk-tabs__tab" id="{{ $uid }}-t{{ $i }}" aria-controls="{{ $uid }}-p{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" @if($i) tabindex="-1" @endif data-tab>{{ $tab['label'] }}</button>
            @endforeach
        </div>
        @foreach ($block['tabs'] as $i => $tab)
            <div class="blk-tabs__panel" role="tabpanel" id="{{ $uid }}-p{{ $i }}" aria-labelledby="{{ $uid }}-t{{ $i }}" data-tab-panel @if($i) hidden @endif>
                <div class="blk-tabs__copy">
                    <span class="stack__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ $tab['title'] }}</h3>
                    <p>{{ $tab['body'] }}</p>
                </div>
                <div class="blk-tabs__art"><x-media :src="$tab['image']" width="1000" height="760" :alt="$tab['title'].': '.$block['title']" /></div>
            </div>
        @endforeach
    </div>
</section>
