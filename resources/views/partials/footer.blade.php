<footer class="site-footer">
    <div class="container">
        <p class="site-footer__shout" aria-hidden="true" data-reveal>{{ content('footer.shout_1') }}<br>{{ content('footer.shout_2') }}</p>

        <div class="site-footer__grid">
            <div class="site-footer__brand">
                <x-logo variant="alternate" />
                <p>{{ brand('footer_blurb') }}</p>
                <x-social-links style="circle" :labels="false" />
            </div>

            <div>
                <h2 class="site-footer__heading">{{ content('footer.services_heading') }}</h2>
                <ul role="list" class="site-footer__links">
                    @foreach ($navServices as $svc)
                        <li><a href="{{ route('services.show', $svc->slug) }}">{{ $svc->nav_title }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="site-footer__heading">{{ content('footer.company_heading') }}</h2>
                <ul role="list" class="site-footer__links">
                    @foreach (content('footer.company_links') as $link)
                        <li><a href="{{ route($link['route']) }}">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
                <x-button :href="route('contact')" variant="accent" class="site-footer__cta">{{ content('nav_cta') }}</x-button>
            </div>
        </div>

        <div class="site-footer__bottom">
            <p>&copy;{{ date('Y') }} {{ brand('name') }}. All rights reserved.</p>
            <p class="site-footer__legal"><a href="{{ route('privacy') }}">Privacy</a><span aria-hidden="true">|</span><a href="{{ route('terms') }}">Terms</a></p>
        </div>
    </div>
</footer>
