<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ trans('installer::installer_messages.title') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('installer/img/favicon/favicon-16x16.png') }}" sizes="16x16"/>
    <link rel="icon" type="image/png" href="{{ asset('installer/img/favicon/favicon-32x32.png') }}" sizes="32x32"/>
    <link rel="icon" type="image/png" href="{{ asset('installer/img/favicon/favicon-96x96.png') }}" sizes="96x96"/>

    <link href="{{ asset('installer/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('installer/css/style.css') }}" rel="stylesheet"/>
    <link href="{{ asset('installer/css/fontawesome/css/all.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('installer/css/toastr.min.css') }}" rel="stylesheet">

    @yield('style')

</head>
<body>
<div class="master">
    <div class="box">
        <div class="header">
            <img src="{{ asset('installer/img/default/logo.png') }}" height="80px" alt="">
            <h1 class="header__title">@yield('title')</h1>
        </div>
        <ul class="step">
            @foreach (config('installer.steps', []) as $key => $step)
                @php 
                $showLink = !empty($step["showLink"]) && ($step["showLink"] === true || (is_array($step["showLink"]) && \Chtidom\LaravelEasyInstaller\Helpers\MenusHelper::isLinkable($step["key"])));
                $txt = trans("installer::installer_messages.".$step['tooltip']);
                @endphp
                <li class="step__divider"></li>
                <li class="step__item {{ isActive('LaravelInstaller::' . $step['key']) }} {{ !empty($step['tooltip']) ? 'has-tooltip' : '' }}">
                    @if ($showLink)
                    <a href="{{ route('LaravelInstaller::'.$step['uri']) }}" class="text-decoration-none position-relative d-inline-block">
                    @endif
                    
                    <i class="step__icon {{ $step['icon'] ?? '' }}"></i>

                    @if ($key)
                    @if (\Chtidom\LaravelEasyInstaller\Helpers\MenusHelper::isCompleted($step["key"]))
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
                    <i class="fa-solid  fa-square-check success"></i>
                    </span>
                    @else
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <i class="fa-solid fa-circle-xmark danger"></i>
                    </span>
                    @endif
                    @endif
                    
                    @if ($showLink)
                    </a>
                    @endif

                    @if (!empty($step['tooltip']))
                    <span class="tooltiptext">{{ $txt }}</span>
                    @endif
                </li>
            @endforeach
            <li class="step__divider"></li>
        </ul>
        <div class="main">
            @yield('container')
        </div>
        <div class="footer">
            <img src="{{ asset('installer/img/logo_cnrs.png')}}" class="float-left ms-3">
            <img src="{{ asset('installer/img/logo_mri.png')}}" class="float-right me-3">
        </div>
    </div>
</div>
</body>
@yield('scripts')
<script src="{{ asset('installer/js/jQuery-2.2.0.min.js') }}"></script>
<script src="{{ asset('installer/helpers/helper.js')}}"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>
</html>
