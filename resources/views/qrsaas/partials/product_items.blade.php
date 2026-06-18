<div>
    <div class="feat-card">
        <img src="{{ $image }}" alt="{{ $title['value'] }}">
        <div class="feat-body">
            <h3 class="ckedit" id="{{ $title['key'] }}" key="{{ $title['key'] }}">{{ $title['value'] }}</h3>
            <p class="ckedit" id="{{ $subtitle['key'] }}" key="{{ $subtitle['key'] }}">{{ $subtitle['value'] }}</p>
            <ul class="feat-ul">
                @foreach ($features as $feat)
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span class="ckedit" id="{{ $feat['key'] }}" key="{{ $feat['key'] }}">{{ $feat['value'] }}</span>
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('newrestaurant.register') }}" class="feat-cta">
                {{ $button_name }} <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>
