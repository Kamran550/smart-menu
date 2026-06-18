<footer class="qr-footer">
    <div class="footer-grid">

        <div class="footer-brand">
            <img src="{{ config('global.site_logo') }}" alt="{{ config('app.name') }}">
            <p>
                <span class="ckedit" key="hero_title" id="footer_title">{{ __('qrlanding.hero_title') }}</span><br>
                <span class="ckedit" key="hero_subtitle" id="footer_subtitle">{{ __('qrlanding.hero_subtitle') }}</span>
            </p>
        </div>

        <div class="footer-col">
            <h6>{{ __('qrlanding.helpful_links') }}</h6>
            <ul>
                @foreach ($pages as $page)
                    <li><a href="/blog/{{ $page->slug }}" target="_blank">{{ $page->title }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="footer-col">
            <h6>{{ __('qrlanding.my_account') }}</h6>
            <ul>
                <li>
                    <a href="/login" target="_blank">
                        @auth {{ __('qrlanding.dashboard') }} @endauth
                        @guest {{ __('qrlanding.login') }} @endguest
                    </a>
                </li>
                @guest
                    <li><a href="{{ route('newrestaurant.register') }}" target="_blank">{{ __('qrlanding.register') }}</a></li>
                @endguest
            </ul>
        </div>

        @guest
        <div class="footer-col">
            <h6>{{ __('qrlanding.register') }}</h6>
            <form action="{{ route('newrestaurant.register') }}" class="footer-form">
                <input type="text"  name="name"  placeholder="{{ __('qrlanding.hero_input_name') }}"  required>
                <input type="email" name="email" placeholder="{{ __('qrlanding.hero_input_email') }}" required>
                <input type="text"  name="phone" placeholder="{{ __('qrlanding.hero_input_phone') }}" required>
                <button type="submit">{{ __('qrlanding.join_now') }}</button>
            </form>
        </div>
        @endguest

    </div>

    <div class="footer-bottom">
        <p>
            © <a href="{{ config('app.url') }}" target="_blank">{{ config('app.name') }}</a>
            {{ date('Y') }}. {{ __('All rights reserved') }}.
        </p>
        <div class="footer-socials">
            @if(!empty(config('global.facebook')))
                <a href="{{ config('global.facebook') }}" target="_blank" aria-label="Facebook">
                    <i class="fab fa-facebook-square"></i>
                </a>
            @endif
            @if(!empty(config('global.instagram')))
                <a href="{{ config('global.instagram') }}" target="_blank" aria-label="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
            @endif
        </div>
    </div>
</footer>
