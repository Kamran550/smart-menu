@extends('layouts.front', ['title' => __('User Profile')])
@if (strlen(config('settings.recaptcha_site_key')) > 2)
    @section('head')
    {!! htmlScriptTagJsApi([]) !!}
    @endsection
@endif

@section('content')
    @include('users.partials.header', [
        'title' => "",
        'headerImage' => config('global.restorant_details_cover_image')
    ])

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-8 offset-xl-2">
                <div class="card bg-secondary shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <h3 class="col-12 mb-0">{{ __('Register your restaurant') }}</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="{{ getFormId() }}" method="post" action="{{ route('newrestaurant.store') }}" autocomplete="off" onsubmit="showLoadingModal()">
                            @csrf

                            <h6 class="heading-small text-muted mb-4">{{ __('Restaurant information') }}</h6>
                            @if (session('status'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('status') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                            <div class="pl-lg-4">
                                <div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="name">{{ __('Restaurant Name') }}</label>
                                    <input type="text" name="name" id="name" class="form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}" placeholder="{{ __('Restaurant Name here') }} ..." value="{{ isset($_GET['name']) ? $_GET['name'] : '' }}" required autofocus>
                                    @if ($errors->has('name'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <hr class="my-4" />
                            <h6 class="heading-small text-muted mb-4">{{ __('Owner information') }}</h6>
                            <div class="pl-lg-4">
                                <div class="form-group{{ $errors->has('name_owner') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="name_owner">{{ __('Owner Name') }}</label>
                                    <input type="text" name="name_owner" id="name_owner" class="form-control form-control-alternative{{ $errors->has('name_owner') ? ' is-invalid' : '' }}" placeholder="{{ __('Owner Name here') }} ..." value="{{ isset($_GET['name']) ? $_GET['name'] : '' }}" required autofocus>
                                    @if ($errors->has('name_owner'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('name_owner') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group{{ $errors->has('email_owner') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="email_owner">{{ __('Owner Email') }}</label>
                                    <input type="email" name="email_owner" id="email_owner" class="form-control form-control-alternative{{ $errors->has('email_owner') ? ' is-invalid' : '' }}" placeholder="{{ __('Owner Email here') }} ..." value="{{ isset($_GET['email']) ? $_GET['email'] : '' }}" required autofocus>
                                    @if ($errors->has('email_owner'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('email_owner') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group{{ $errors->has('phone_owner') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="phone_owner">{{ __('Owner Phone') }}</label>
                                    <input type="text" name="phone_owner" id="phone_owner" class="form-control form-control-alternative{{ $errors->has('phone_owner') ? ' is-invalid' : '' }}" placeholder="{{ __('Owner Phone here') }} ..." value="{{ isset($_GET['phone']) ? $_GET['phone'] : '' }}" required autofocus>
                                    @if ($errors->has('phone_owner'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('phone_owner') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="password">{{ __('Password') }}</label>
                                    <input type="password" name="password" id="password" class="form-control form-control-alternative{{ $errors->has('password') ? ' is-invalid' : '' }}" placeholder="{{ __('Password here') }} ..." required>
                                    @if ($errors->has('password'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group{{ $errors->has('password_confirmation') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="password_confirmation">{{ __('Confirm Password') }}</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-alternative{{ $errors->has('password_confirmation') ? ' is-invalid' : '' }}" placeholder="{{ __('Confirm Password here') }} ..." required>
                                    @if ($errors->has('password_confirmation'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('password_confirmation') }}</strong>
                                        </span>
                                    @endif
                                </div>



<div id="loadingModal" class="loading-modal">
    <div class="loading-content">
        <p>{{ __('Wait until your information is confirmed') }}</p>
    </div>
</div>

<!-- Form -->
<form id="restaurantForm" method="post" action="{{ route('newrestaurant.store') }}" autocomplete="off">
    @csrf

    <!-- Save Butonu -->
    <div class="text-center">
        @if (strlen(config('settings.recaptcha_site_key')) > 2)
            @if ($errors->has('g-recaptcha-response'))
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                </span>
            @endif
            {!! htmlFormButton(__('Save'), ['id' => 'thesubmitbtn', 'onclick' => 'triggerLoadingModal(event)', 'class' => 'btn btn-success mt-4']) !!}
        @else
            <button type="submit" id="thesubmitbtn" onclick="triggerLoadingModal(event)" class="btn btn-success mt-4">{{ __('Save') }}</button>
            
            
        @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <br/>
    </div>




    <style>
        /* Genel Popup Stili - Başlangıçta gizli olacak */
.loading-modal {
    display: none; /* Başlangıçta gizli */
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7); /* Arka planı koyu yap */
    color: white;
    text-align: center;
    justify-content: center;
    align-items: center;
    z-index: 9999; /* Popup'ın en üstte görünmesini sağla */
}

.loading-content {
    margin-top: 20%;
    font-size: 24px;
}

/* Sadece mobil cihazlar için Popup'ı göster */
@media (max-width: 767px) {
    .loading-modal.show {
        display: flex; /* Mobilde gösterilecek */
    }
}

    </style>



@endsection

@section('js')
@if (isset($_GET['name']) && $errors->isEmpty())
<script>
    "use strict";
    document.getElementById("thesubmitbtn").click();
</script>
@endif
<script>


function triggerLoadingModal(event) {
    var width = window.innerWidth;

    // Eğer ekran genişliği 767px veya daha küçükse (mobilde)
    if (width <= 767) {
        document.getElementById('loadingModal').classList.add('show');
    }

    // Formu göndermeden önce yükleniyor popup'ını göster
    // Event'i kullanarak formun submit olayını engellemeden önce işlemi tamamla
    setTimeout(function() {
        // Formu gönder
        document.getElementById('restaurantForm').submit();
    }, 2000); // Popup'ı 2 saniye gösterecek
}



    function triggerLoadingModal() {
        // 1 saniye (1000 ms) sonra modalı göster
        setTimeout(function() {
            $('#loadingModal').modal('show');
        }, 1000);
    }
</script>
@endsection
