<section id="demo" class="sec sec-alt">
    <div class="ctr">
        <div class="demo-grid">

            <div class="demo-frame">
                <div class="demo-frame-ring"></div>
                <img src="{{ asset('impactfront') }}/img/qrdemo.jpg" alt="QR Demo">
            </div>

            <div class="demo-body">
                <div class="sec-eye">Demo</div>
                <h2 class="sec-h ckedit" key="demo_title" id="demo_title">
                    <i class="fas fa-edit text-primary ckedit_btn" style="display:none;font-size:13px;margin-right:6px"></i>
                    {{ __('qrlanding.demo_title') }}
                </h2>
                <p>
                    <i class="fas fa-edit text-primary ckedit_btn" style="display:none;font-size:13px;margin-right:6px"></i>
                    <span class="ckedit" key="demo_subtitle" id="demo_subtitle">{{ __('qrlanding.demo_subtitle') }}</span>
                </p>
                <a href="restaurant/coffeestorycafe" target="_blank" class="btn-demo">
                    <i class="fas fa-external-link-alt"></i>
                    {{ __('qrlanding.demo_klik') }}
                </a>
            </div>

        </div>
    </div>
</section>
