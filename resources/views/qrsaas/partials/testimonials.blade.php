<section id="testimonials" class="sec">
    <div class="ctr tc">
        <div class="sec-eye">Rəylər</div>
        <h2 class="sec-h">
            <i class="fas fa-edit text-primary ckedit_btn" style="display:none;font-size:13px;margin-right:6px"></i>
            <span class="ckedit" key="testimonials_title" id="testimonials_title">{{ __('qrlanding.testimonials_title') }}</span>
        </h2>
        <p class="sec-sub">
            <i class="fas fa-edit text-primary ckedit_btn" style="display:none;font-size:13px;margin-right:6px"></i>
            <span class="ckedit" key="testimonials_subtitle" id="testimonials_subtitle">{{ __('qrlanding.testimonials_subtitle') }}</span>
        </p>

        <div class="testi-grid" style="text-align:left">
            @php
                $ts = [
                    ['k'=>'testimonial1','a'=>'testimonial1_author','r'=>'testimonial1_restaurant','img'=>'https://randomuser.me/api/portraits/men/74.jpg'],
                    ['k'=>'testimonial2','a'=>'testimonial2_author','r'=>'testimonial2_restaurant','img'=>'https://randomuser.me/api/portraits/men/62.jpg'],
                    ['k'=>'testimonial3','a'=>'testimonial3_author','r'=>'testimonial3_restaurant','img'=>'https://randomuser.me/api/portraits/women/32.jpg'],
                    ['k'=>'testimonial4','a'=>'testimonial4_author','r'=>'testimonial4_restaurant','img'=>'https://randomuser.me/api/portraits/men/61.jpg'],
                ];
            @endphp

            @foreach($ts as $t)
            <div class="testi-card">
                <div class="testi-stars">
                    @for($i=0;$i<5;$i++)<i class="fas fa-star"></i>@endfor
                </div>
                <p class="testi-q">
                    <i class="fas fa-edit text-primary ckedit_btn" style="display:none;font-size:11px;margin-right:5px"></i>
                    <span class="ckedit" key="{{ $t['k'] }}" id="{{ $t['k'] }}">"{{ __('qrlanding.'.$t['k']) }}"</span>
                </p>
                <div class="testi-author">
                    <img src="{{ $t['img'] }}" class="testi-av" alt="">
                    <div>
                        <div class="testi-nm ckedit" key="{{ $t['a'] }}" id="{{ $t['a'] }}">{{ __('qrlanding.'.$t['a']) }}</div>
                        <div class="testi-rs ckedit" key="{{ $t['r'] }}" id="{{ $t['r'] }}">{{ __('qrlanding.'.$t['r']) }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
