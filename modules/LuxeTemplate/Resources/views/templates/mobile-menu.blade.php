<!-- mobile-menu -->
<section id='mobile-menu'>
    <a class="close-mobile-menu" href="javascript:;" onclick="openNav()"><svg width="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M16.192 6.34l-4.243 4.24 -4.242-4.25 -1.42 1.41 4.242 4.242 -4.242 4.24 1.41 1.41 4.242-4.25 4.243 4.24 1.41-1.42 -4.25-4.25 4.24-4.242Z"/></svg></a>
    <div class='content'>
        <div class="mb-3 text-center">
            @include('luxe-template::templates.theme-toggle-button')
        </div>
        <nav>
            @isset($restorant)
                @if(config('app.isqrsaas'))
                    @if(config('settings.enable_guest_log'))
                        <a href="{{ route('register.visit',['restaurant_id'=>$restorant->id])}}" class="d-flex btn_hero">{{ __('Register visit') }}</a>
                    @endif
                    @if(!config('settings.is_whatsapp_ordering_mode') && !$restorant->getConfig('disable_callwaiter', 0) && strlen(config('broadcasting.connections.pusher.app_id')) > 2 && strlen(config('broadcasting.connections.pusher.key')) > 2 && strlen(config('broadcasting.connections.pusher.secret')) > 2)
                        <a data-toggle="modal" data-target="#modal-form" href='javascript:;' class='d-flex btn_hero'>{{ __('Call Waiter') }}</a>
                    @endif
                    @if(isset($hasGuestOrders)&&$hasGuestOrders)
                        <a href="{{ route('guest.orders') }}" class='d-flex btn_hero'>{{ __('My Orders') }}</a>
                    @endif
                @endif                    
            @endisset

            @if (isset($showGoogleTranslate)&&$showGoogleTranslate&&!$showLanguagesSelector)
                @include('googletranslate::buttons')
            @endif
            @if ($showLanguagesSelector)
                <div class='item has-submenu'>
                    <a href='javascript:;'>{{ $currentLanguage }}<span class='toggle-submenu'><i class="las la-angle-down"></i></span></a>
                    <div class='submenu'>
                        @foreach ($restorant->localmenus()->get() as $language)
                            @if ($language->language!=config('app.locale'))
                                <div class='item'><a href='?lang={{ $language->language }}'>{{$language->languageName}}</a></div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </nav>

        @if ($canDoOrdering)
            @include('luxe-template::templates.side_cart',['id'=>'cartListMobile','idtotal'=>"totalPricesMobile"])
        @endif
        @if (isset($doWeHaveImpressumApp)&&$doWeHaveImpressumApp&&strlen($restorant->getConfig('impressum_value',''))>5)
            <div class="impressum">
                <h6>{{$restorant->getConfig('impressum_title','')}}</h6>
                <p><small><?php echo $restorant->getConfig('impressum_value',''); ?>.</small></p>
            </div>
        @endif
    </div>
</section>
