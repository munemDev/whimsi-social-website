<?php

if (! function_exists('brand')) {
    /** Shortcut for config('brand.*'). */
    function brand(?string $key = null, mixed $default = null): mixed
    {
        return $key === null ? config('brand') : config('brand.'.$key, $default);
    }
}

if (! function_exists('content')) {
    /** Shortcut for config('content.*'). */
    function content(string $key, mixed $default = null): mixed
    {
        return config('content.'.$key, $default);
    }
}

if (! function_exists('show_placeholder')) {
    /** Whether an item flagged as placeholder may be rendered. */
    function show_placeholder(array|bool|null $item): bool
    {
        $flag = is_array($item) ? ($item['placeholder'] ?? false) : (bool) $item;

        return ! $flag || config('brand.show_placeholders');
    }
}
