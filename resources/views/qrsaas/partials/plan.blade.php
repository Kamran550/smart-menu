<div class="price-card {{ isset($ishot) && $ishot ? 'hot' : '' }}">

    @if(isset($ishot) && $ishot)
        <div class="price-hot-tag">Ən Populyar</div>
    @endif

    <div>
        <span class="price-cur">{{ config('settings.cashier_currency') }}</span>
        <span class="price-num">{{ $plan['price'] }}</span>
        <span class="price-per">/ {{ $plan['period'] == 1 ? __('qrlanding.month') : __('qrlanding.year') }}</span>
    </div>

    <div class="price-name">{{ __($plan['name']) }}</div>
    <div class="price-desc">{{ __($plan['description']) }}</div>

    <hr class="price-hr">

    <ul class="price-feats">
        @foreach (explode(',', $plan['features']) as $feat)
            <li>
                <i class="fas fa-check-circle"></i>
                <span>{{ __($feat) }}</span>
            </li>
        @endforeach
    </ul>

    <a href="{{ route('newrestaurant.register') }}"
       class="price-btn {{ isset($ishot) && $ishot ? 'price-btn-fill' : 'price-btn-out' }}">
        {{ __('qrlanding.join_now') }} <i class="fas fa-arrow-right" style="margin-left:6px"></i>
    </a>

</div>
