@section('addiitional_button_1')
    <div class="googleTranslateHolder">
        <div id="google_translate_element_desktop" style="background-color:#0000;padding: 0px 12px 0px 12px;"></div>
    </div>
@endsection

@section('addiitional_button_1_mobile')
    <div class="googleTranslateHolderMobile">
        <div id="google_translate_element_mobile" style="background-color:#0000;padding: 0px 12px 0px 12px;"></div>
    </div>
@endsection

{{-- Google Translate Script --}}
@push('scripts')
<script type="text/javascript">
function googleTranslateElementInit() {
    console.log('Initializing Google Translate...');
    console.log('Available languages: {{ $showGTLanguages ?? "az,en,ru" }}');
    
    // Desktop versiya
    if (document.getElementById('google_translate_element_desktop')) {
        new google.translate.TranslateElement({
            pageLanguage: '{{ app()->getLocale() }}',
            includedLanguages: '{{ $showGTLanguages ?? "az,en,ru" }}',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        }, 'google_translate_element_desktop');
        console.log('Desktop Google Translate initialized');
    }
    
    // Mobile versiya
    if (document.getElementById('google_translate_element_mobile')) {
        new google.translate.TranslateElement({
            pageLanguage: '{{ app()->getLocale() }}',
            includedLanguages: '{{ $showGTLanguages ?? "az,en,ru" }}',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        }, 'google_translate_element_mobile');
        console.log('Mobile Google Translate initialized');
    }
}

// Script yüklənəndən sonra initialize et
document.addEventListener('DOMContentLoaded', function() {
    if (typeof google === 'undefined' || !google.translate) {
        // Google Translate script-i yüklə
        var script = document.createElement('script');
        script.type = 'text/javascript';
        script.src = '//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
        document.head.appendChild(script);
    } else {
        // Əgər artıq yüklənibsə, birbaşa initialize et
        googleTranslateElementInit();
    }
});
</script>
@endpush