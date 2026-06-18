<div class="modal fade" id="modal-new-address" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modal-title-notification">{{ __('Add new address') }}</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="card bg-secondary shadow border-0">
                    <div class="card-body px-lg-5 py-lg-5">
                        <!-- Form Başlangıcı -->
                        <form action="{{ route('addresses.store') }}" method="POST">
                            @csrf  <!-- CSRF Token Ekleme -->
                            <div class="form-group{{ $errors->has('new_address') ? ' has-danger' : '' }}">
                                <input class="form-control" name="new_address" id="new_address" placeholder="{{ __('New address here') }} ..." type="text" required>
                                @if ($errors->has('new_address'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('new_address') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <!-- Harita Alanı -->
                            <div id="map2" class="form-control form-control-alternative" style="height: 300px;"></div>

                            <!-- Gizli Alanlar: Latitude ve Longitude için -->
                            <input type="hidden" name="lat" id="lat">
                            <input type="hidden" name="lng" id="lng">

                            <div class="text-center">
                                <button type="submit" id="submitNewAddress" class="btn btn-primary my-4">{{ __('Save') }}</button>
                            </div>
                        </form>
                        <!-- Form Sonu -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    // Google Maps API'yi Yükleyin ve Harita Fonksiyonunu Başlatın
    var map, marker, lat, lng;
    
    function initMap() {
        map = new google.maps.Map(document.getElementById('map2'), {
            center: { lat: 40.7128, lng: -74.0060 }, // Varsayılan konum: New York
            zoom: 13
        });

        marker = new google.maps.Marker({
            position: { lat: 40.7128, lng: -74.0060 }, // Varsayılan konum
            map: map,
            draggable: true
        });

        // Konum seçildikçe Latitude ve Longitude değerlerini güncelle
        google.maps.event.addListener(map, 'click', function(event) {
            marker.setPosition(event.latLng);
            lat = event.latLng.lat();
            lng = event.latLng.lng();
            document.getElementById('lat').value = lat;
            document.getElementById('lng').value = lng;
        });

        // Marker'ı sürükleyerek konum seçildiğinde de Latitude ve Longitude değerlerini güncelle
        google.maps.event.addListener(marker, 'dragend', function(event) {
            lat = event.latLng.lat();
            lng = event.latLng.lng();
            document.getElementById('lat').value = lat;
            document.getElementById('lng').value = lng;
        });
    }

    // Google Maps API'yi başlatmak için
    function loadMapScript() {
        var script = document.createElement('script');
        script.src = "https://maps.googleapis.com/maps/api/js?key={{ config('settings.google_maps_api_key') }}&callback=initMap";
        script.async = true;
        script.defer = true;
        document.head.appendChild(script);
    }

    // Sayfa yüklendiğinde harita script'ini yükle
    window.onload = loadMapScript;
</script>
