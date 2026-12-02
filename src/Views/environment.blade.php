@extends('installer::layouts.master')

@section('title', trans('installer::installer_messages.environment.title'))
@section('container')
    <form method="post" action="{{ route('LaravelInstaller::environmentSave') }}" id="env-form">
        <div id="alert"></div>
        <div class="row">
            <div class="col-4 mb-3">
                <label class="form-label required" for="default_language">
                    {{ trans('installer::installer_messages.environment.default_language') }}
                </label>
                <select id="default_language" name="default_language" class="form-control">
                    <option value="fr">{{ trans('installer::installer_messages.french') }}</option>
                    <option value="en">{{ trans('installer::installer_messages.english') }}</option>
                </select>
            </div>

            <div class="col-8 mb-3">
                <label class="form-label required" for="application_name">
                    {{ trans('installer::installer_messages.environment.application_name') }}
                </label>
                <input type="text" id="application_name" name="application_name" class="form-control">
                <i class="help">{{ trans('installer::installer_messages.environment.application_name_help') }}</i>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label required" for="crypting_key">
                {{ trans('installer::installer_messages.environment.crypting_key') }}
            </label>
            <div class="input-group">
                <input type="text" id="crypting_key" name="crypting_key" class="form-control" aria-describedby="generate-key">
                <button class="btn btn-secondary" type="button" id="generate-key" onclick="generateAlphaNum(16, 'crypting_key')">
                    <i class="fa fa-key"></i> {{  trans('installer::installer_messages.generate') }}
                </button>
            </div>
            <i class="help">{{ trans('installer::installer_messages.environment.crypting_key_help') }}</i>
        </div>

        <div class="mb-3">
            <label class="form-label required" for="init_crypting_vector">
                {{ trans('installer::installer_messages.environment.init_crypting_vector') }}
            </label>
            <div class="input-group">
                <input type="text" id="init_crypting_vector" name="init_crypting_vector" class="form-control" aria-describedby="generate-vector">
                <button class="btn btn-secondary" type="button" id="generate-vector" onclick="generateDigits(16, 'init_crypting_vector')">
                    <i class="fa fa-key"></i> {{  trans('installer::installer_messages.generate') }}
                </button>
            </div>
            <i class="help">{{ trans('installer::installer_messages.environment.init_crypting_vector_help') }}</i>
        </div>

        <div class="row">
            <div class="col mb-3">
                <label class="form-label required" for="application_admin_id">
                    {{ trans('installer::installer_messages.environment.application_admin_id') }}
                </label>
                <input type="text" id="application_admin_id" name="application_admin_id" class="form-control">
                <i class="help">{{ trans('installer::installer_messages.environment.application_admin_id_help') }}</i>
            </div>
            <div class="col mb-3">
                <label class="form-label required" for="application_admin_mail">
                    {{ trans('installer::installer_messages.environment.application_admin_mail') }}
                </label>
                <input type="text" id="application_admin_mail" name="application_admin_mail" class="form-control">
                <i class="help">{{ trans('installer::installer_messages.environment.application_admin_mail_help') }}</i>
            </div>
        </div>

        <div class="row">
            <div class="col mb-3">
                <label class="form-label required" for="application_admin_password">
                    {{ trans('installer::installer_messages.environment.application_admin_password') }}
                </label>
                <input type="password" id="application_admin_password" name="application_admin_password" class="form-control">
                <i class="help">{!! trans('installer::installer_messages.environment.application_admin_password_help') !!}</i>
            </div>
            <div class="col mb-3">
                <label class="form-label required" for="application_admin_password_confirmation">
                    {{ trans('installer::installer_messages.environment.application_admin_password_confirmation') }}
                </label>
                <input type="password" id="application_admin_password_confirmation" name="application_admin_password_confirmation" class="form-control">
            </div>
        </div>

        <div class="modal-footer">
            <div class="buttons">
                <a class="button" onclick="checkEnv();return false">
                    {{ trans('installer::installer_messages.next') }}
                </a>
            </div>
        </div>
    </form>
    <script>
        function checkEnv() {
            $.easyAjax({
                url: "{!! route('LaravelInstaller::environmentSave') !!}",
                type: "GET",
                data: $("#env-form").serialize(),
                container: "#env-form",
                messagePosition: "toastr"
            });
        }

        function generateAlphaNum(n, targetId) {
            var chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            var result = '';
            var bytes = new Uint8Array(n * 2);

            while (result.length < n) {
                window.crypto.getRandomValues(bytes);
                for (var i = 0; i < bytes.length && result.length < n; i++) {
                    // 248 = 62 * 4 : on rejette les valeurs au-dessus pour garder une distribution uniforme
                    if (bytes[i] < 248) {
                        result += chars.charAt(bytes[i] % chars.length);
                    }
                }
            }

            document.getElementById(targetId).value = result;
        }

        function generateDigits(n, targetId) {
            var digits = '';
            var bytes = new Uint8Array(n * 2);

            while (digits.length < n) {
                window.crypto.getRandomValues(bytes);
                for (var i = 0; i < bytes.length && digits.length < n; i++) {
                    // On rejette les valeurs >= 250 pour que chaque chiffre ait la même probabilité
                    if (bytes[i] < 250) {
                        digits += bytes[i] % 10;
                    }
                }
            }

            document.getElementById(targetId).value = digits;
        }

        generateAlphaNum(16, 'crypting_key');
        generateDigits(16, 'init_crypting_vector');
    </script>
@endsection
@section('scripts')
    <script src="{{ asset('installer/js/jQuery-2.2.0.min.js') }}"></script>
    <script src="{{ asset('installer/helpers/helper.js')}}"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
@endsection