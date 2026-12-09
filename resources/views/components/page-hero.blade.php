@props(['tone' => 'primary', 'align' => 'center'])
<section {{ $attributes->merge(['class' => 'page-hero section--'.$tone.' page-hero--'.$align]) }}>
    <div class="container">{{ $slot }}</div>
</section>
