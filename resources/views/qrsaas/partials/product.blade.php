<section id="product" class="sec">
    <div class="ctr">
        <div class="tc">
            <div class="sec-eye">{{ __('qrlanding.product') }}</div>
            <h2 class="sec-h">
                <i class="fas fa-edit text-primary ckedit_btn" style="display:none;font-size:13px;margin-right:6px"></i>
                <span class="ckedit" key="product_title" id="product_title">{{ __('qrlanding.product_title') }}</span>
            </h2>
            <p class="sec-sub">
                <i class="fas fa-edit text-primary ckedit_btn" style="display:none;font-size:13px;margin-right:6px"></i>
                <span class="ckedit" key="product_description" id="product_description">{{ __('qrlanding.product_description') }}</span>
            </p>
            <p class="sec-sub" style="margin-top:6px">
                <i class="fas fa-edit text-primary ckedit_btn" style="display:none;font-size:13px;margin-right:6px"></i>
                <strong class="ckedit" key="product_subtitle" id="product_subtitle">{{ __('qrlanding.product_subtitle') }}</strong>
            </p>
        </div>

        <div class="feat-grid">
            @foreach ($features as $feature)
                @include('qrsaas.partials.product_items', $feature)
            @endforeach
        </div>
    </div>
</section>
