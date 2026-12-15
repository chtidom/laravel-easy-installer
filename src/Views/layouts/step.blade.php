{{-- Gabarit générique d'une étape (cf. InstallerStepController pour les variables).
     Points d'extension d'une vue spécifique :
       @section('after_form')    contenu entre le formulaire et le bouton "Suivant"
       @section('check_env')     remplace le corps de checkEnv()
       @section('extra_scripts') scripts supplémentaires
--}}
@extends('installer::layouts.master')

@section('title', trans("installer::installer_messages.{$step}.title"))
@section('container')
    <form method="post" action="{{ route('LaravelInstaller::' . $step . 'Save') }}" id="env-form">
        @csrf
        <div id="alert"></div>

        @if (!empty($notice))
            <div class="alert alert-warning">{{ trans('installer::installer_messages.' . $notice) }}</div>
        @endif

        @include('installer::partials.form', ['sections' => $sections])

        @yield('after_form')

        <div class="modal-footer">
            <div class="buttons">
                <a class="btn btn-primary" onclick="checkEnv();return false">
                    {{ trans('installer::installer_messages.next') }}
                </a>
            </div>
        </div>
    </form>
    <label class="required">{{ trans('installer::installer_messages.compulsory_fields') }}</label>
@endsection

@section('scripts')
    <script>
        @hasSection('check_env')
            @yield('check_env')
        @else
        function checkEnv() {
            $.easyAjax({
                url: "{!! route('LaravelInstaller::' . $step . 'Save') !!}",
                type: "POST",
                data: $("#env-form").serialize(),
                container: "#env-form",
                messagePosition: "{{ $messagePosition }}"
            });
        }
        @endif

        @if (!empty($test))
        function checkConnexion() {
            @if (!empty($testRequired))
            @if (!empty($toastrPosition))
            toastr.options = { positionClass: @json($toastrPosition) };
            @endif
            var missing = @json($testRequired).some(function (id) { return !$('#' + id).val(); });
            if (missing) {
                $.showToastr(@json(implode('<br>', array_map(fn ($k) => trans('installer::installer_messages.' . $k), $testError))), 'error');
                return;
            }
            @endif

            $.easyAjax({
                type: 'POST',
                dataType: 'json',
                url: "{!! route('LaravelInstaller::' . $step . 'Test') !!}",
                data: $("#env-form").serialize(),
                messagePosition: "toastr"
            });
        }
        @endif
    </script>
    @yield('extra_scripts')
@endsection