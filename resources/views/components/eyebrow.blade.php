@props(['tone' => null, 'as' => 'p'])
<{{ $as }} {{ $attributes->merge(['class' => 'eyebrow'.($tone ? ' eyebrow--'.$tone : '')]) }}>{{ $slot }}</{{ $as }}>
