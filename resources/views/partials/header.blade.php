<header class="site-header" data-header>
    <div class="container site-header__inner">
        <a href="{{ route('home') }}" class="site-header__logo" aria-label="{{ brand('name') }} home">
            <x-logo variant="primary" />
        </a>

        <nav class="nav" aria-label="Primary">
            <ul class="nav__list" role="list">
                @foreach (content('nav') as $item)
                    @if (! empty($item['dropdown']))
                        <li class="nav__item nav__item--dropdown" data-dropdown>
                            <a href="{{ route($item['route']) }}" class="nav__link @if(request()->routeIs('services.*')) is-active @endif">{{ $item['label'] }}</a>
                            <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="nav-services" data-dropdown-toggle>
                                <x-icon name="chevron-down" size="16" label="Show services" />
                            </button>
                            <ul class="nav__dropdown" id="nav-services" role="list">
                                @foreach ($navServices as $svc)
                                    <li><a href="{{ route('services.show', $svc->slug) }}"><x-icon :name="$svc->icon ?? 'sparkle'" size="18" />{{ $svc->nav_title }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <li class="nav__item"><a href="{{ route($item['route']) }}" class="nav__link @if(request()->routeIs(str($item['route'])->before('.').'*')) is-active @endif">{{ $item['label'] }}</a></li>
                    @endif
                @endforeach
            </ul>
        </nav>

        <div class="site-header__actions">
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle>
                <span class="sr-only">Menu</span>
                <x-icon name="menu" size="26" class="menu-toggle__open" />
                <x-icon name="close" size="26" class="menu-toggle__close" />
            </button>
            <x-button :href="route('contact')" variant="accent" class="site-header__cta">{{ content('nav_cta') }}</x-button>
        </div>
    </div>

    <div class="mobile-menu" id="mobile-menu" data-mobile-menu hidden>
        <nav aria-label="Mobile">
            <ul role="list" class="mobile-menu__list">
                @foreach (content('nav') as $item)
                    <li>
                        <a href="{{ route($item['route']) }}" class="mobile-menu__link">{{ $item['label'] }}</a>
                        @if (! empty($item['dropdown']))
                            <ul role="list" class="mobile-menu__sub">
                                @foreach ($navServices as $svc)
                                    <li><a href="{{ route('services.show', $svc->slug) }}">{{ $svc->nav_title }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
            <x-social-links style="inline" class="mobile-menu__social" />
        </nav>
    </div>
</header>
