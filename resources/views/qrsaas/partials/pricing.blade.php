<section id="pricing" class="sec sec-alt">
    <div class="ctr tc">
        <div class="sec-eye">{{ __('qrlanding.pricing') }}</div>
        <h2 class="sec-h">
            <i class="fas fa-edit text-primary ckedit_btn" style="display:none;font-size:13px;margin-right:6px"></i>
            <span class="ckedit" key="pricing_title" id="pricing_title">{{ __('qrlanding.pricing_title') }}</span>
        </h2>
        <p class="sec-sub">
            <i class="fas fa-edit text-primary ckedit_btn" style="display:none;font-size:13px;margin-right:6px"></i>
            <span class="ckedit" key="pricing_subtitle" id="pricing_subtitle">{{ __('qrlanding.pricing_subtitle') }}</span>
        </p>

        <div class="price-wrap">
            @foreach ($plans as $index => $plan)
                @include('qrsaas.partials.plan', ['plan' => $plan, 'col' => $col, 'ishot' => ($index == 1)])
            @endforeach
        </div>
    </div>
</section>
