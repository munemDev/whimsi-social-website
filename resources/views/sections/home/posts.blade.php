@php $p = config('posts'); @endphp
<section class="posts section section--tint" aria-labelledby="posts-title">
    <div class="container container--wide">
        <div class="posts__head">
            <div>
                <x-eyebrow tone="brand" data-reveal>{{ $p['eyebrow'] }}</x-eyebrow>
                <h2 class="display posts__title" id="posts-title" data-reveal>{{ $p['title'] }}</h2>
            </div>
            <p class="posts__body" data-reveal>{{ $p['body'] }}</p>
        </div>

        <ul class="posts__grid" role="list">
            @foreach ($p['items'] as $i => $post)
                <li class="post-tile" data-reveal style="--d: {{ ($i % 4) * 60 }}ms">
                    <figure>
                        <img src="{{ asset('assets/images/posts/'.$post['file'].'.webp') }}" alt="{{ $post['alt'] }}" width="864" height="1080" loading="lazy" decoding="async">
                        <figcaption><strong>{{ $post['brand'] }}</strong><span>{{ $post['type'] }}</span></figcaption>
                    </figure>
                </li>
            @endforeach
        </ul>
        <p class="posts__note">{{ $p['note'] }}</p>
    </div>
</section>
