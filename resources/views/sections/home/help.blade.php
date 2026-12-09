@php $c = content('home.help'); @endphp
<section class="help section section--white" aria-labelledby="help-title">
    <div class="container container--narrow">
        <h2 class="display center help__title" id="help-title" data-reveal>{{ $c['title'] }}</h2>
        <p class="center" data-reveal>{{ $c['body'] }}</p>
        <ul class="bubbles" role="list">
            @foreach ($c['bubbles'] as $b)
                <li class="bubble-row bubble-row--{{ $b['side'] }}" data-reveal>
                    <a href="{{ route($b['route']) }}" class="bubble bubble--{{ $b['tone'] }} bubble--{{ $b['side'] }}">
                        <span>{{ $b['label'] }}</span><x-icon name="arrow-right" size="26" />
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
