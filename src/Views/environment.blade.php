@extends('installer::layouts.master')

@section('title', trans('installer::installer_messages.environment.title'))
@section('container')
    <form method="post" action="{{ route('LaravelInstaller::environmentSave') }}" id="env-form">
        @csrf()
        <div id="alert"></div>
        <div class="row">
            <div class="col-4 mb-3">
                <label class="form-label required" for="default_language">
                    {{ trans('installer::installer_messages.environment.default_language') }}
                </label>
                <select id="APP_LANGUAGE" name="APP_LANGUAGE" class="form-control">
                    <option value="fr" @if($screenData['APP_LANGUAGE'] == 'fr') selected @endif>{{ trans('installer::installer_messages.french') }}</option>
                    <option value="en" @if($screenData['APP_LANGUAGE'] == 'en') selected @endif>{{ trans('installer::installer_messages.english') }}</option>
                </select>
            </div>

            <div class="col-8 mb-3">
                <label class="form-label required" for="APP_NAME">
                    {{ trans('installer::installer_messages.environment.application_name') }}
                </label>
                <input type="text" id="APP_NAME" name="APP_NAME" class="form-control" value="{{ $screenData['APP_NAME'] }}">
                <i class="help">{{ trans('installer::installer_messages.environment.application_name_help') }}</i>
            </div>
        </div>

        <div class="row">
            <div class="col mb-3">
                <label class="form-label required" for="ENCRYPTION_KEY">
                    {{ trans('installer::installer_messages.environment.crypting_key') }}
                </label>
                <div class="input-group">
                    <input type="text" id="ENCRYPTION_KEY" name="ENCRYPTION_KEY" class="form-control" aria-describedby="generate-key" value="{{ $screenData['ENCRYPTION_KEY'] }}">
                    <button class="btn btn-secondary" type="button" id="generate-key" onclick="generateAlphaNum(16, 'ENCRYPTION_KEY')">
                        <i class="fa fa-key"></i> {{  trans('installer::installer_messages.generate') }}
                    </button>
                </div>
                <i class="help">{{ trans('installer::installer_messages.environment.crypting_key_help') }}</i>
            </div>

            <div class="col mb-3">
                <label class="form-label required" for="ENCRYPTION_IV">
                    {{ trans('installer::installer_messages.environment.init_crypting_vector') }}
                </label>
                <div class="input-group">
                    <input type="text" id="ENCRYPTION_IV" name="ENCRYPTION_IV" class="form-control" aria-describedby="generate-vector" value="{{ $screenData['ENCRYPTION_IV'] }}">
                    <button class="btn btn-secondary" type="button" id="generate-vector" onclick="generateDigits(16, 'ENCRYPTION_IV')">
                        <i class="fa fa-key"></i> {{  trans('installer::installer_messages.generate') }}
                    </button>
                </div>
                <i class="help">{{ trans('installer::installer_messages.environment.init_crypting_vector_help') }}</i>
            </div>
        </div>

        <div class="row">
            <div class="col mb-3">
                <label class="form-label required" for="ADMIN_LOGIN">
                    {{ trans('installer::installer_messages.environment.application_admin_id') }}
                </label>
                <input type="text" id="ADMIN_LOGIN" name="ADMIN_LOGIN" class="form-control" value="{{ $screenData['ADMIN_LOGIN'] }}">
                <i class="help">{{ trans('installer::installer_messages.environment.application_admin_id_help') }}</i>
            </div>
            <div class="col mb-3">
                <label class="form-label required" for="ADMIN_EMAIL">
                    {{ trans('installer::installer_messages.environment.application_admin_mail') }}
                </label>
                <input type="text" id="ADMIN_EMAIL" name="ADMIN_EMAIL" class="form-control" value="{{ $screenData['ADMIN_EMAIL'] }}">
                <i class="help">{{ trans('installer::installer_messages.environment.application_admin_mail_help') }}</i>
            </div>
        </div>

        <div class="row">
            <div class="col mb-3">
                <label class="form-label required" for="ADMIN_PASSWORD">
                    {{ trans('installer::installer_messages.environment.application_admin_password') }}
                </label>
                <input type="password" id="ADMIN_PASSWORD" name="ADMIN_PASSWORD" class="form-control">
                <i class="help">{!! trans('installer::installer_messages.environment.application_admin_password_help') !!}</i>
            </div>
            <div class="col mb-3">
                <label class="form-label required" for="ADMIN_PASSWORD_confirmation">
                    {{ trans('installer::installer_messages.environment.application_admin_password_confirmation') }}
                </label>
                <input type="password" id="ADMIN_PASSWORD_confirmation" name="ADMIN_PASSWORD_confirmation" class="form-control">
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
    <label class="required">{{ trans('installer::installer_messages.compulsory_fields') }}</label>
    <script>
        function checkEnv() {
            $.easyAjax({
                url: "{!! route('LaravelInstaller::environmentSave') !!}",
                type: "POST",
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

        @if (empty($screenData["ENCRYPTION_KEY"]))
        generateAlphaNum(16, 'ENCRYPTION_KEY');
        generateDigits(16, 'ENCRYPTION_IV');
        @endif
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