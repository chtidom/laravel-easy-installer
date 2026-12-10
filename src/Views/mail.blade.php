@extends('installer::layouts.master')

@section('title', trans('installer::installer_messages.mail.title'))

@section('container')
    <form method="post" action="{{ route('LaravelInstaller::environmentSave') }}" id="env-form">
        @csrf()
        <div class="row">
            <div class="col-4 mb-3">
                <label class="form-label required" for="MAIL_MAILER">
                    {{ trans('installer::installer_messages.mail.mailer') }}
                </label>
                <div class="input-group">
                    <input type="text" id="MAIL_MAILER" name="MAIL_MAILER" class="form-control" value="{{ $screenData['MAIL_MAILER'] }}">
                </div>
                <i class="help">{{ trans('installer::installer_messages.mail.mailer_help') }}</i>
            </div>

            <div class="col-4 mb-3">
                <label class="form-label required" for="MAIL_HOST">
                    {{ trans('installer::installer_messages.mail.host') }}
                </label>
                <div class="input-group">
                    <input type="text" id="MAIL_HOST" name="MAIL_HOST" class="form-control" value="{{ $screenData['MAIL_HOST'] }}">
                </div>
                <i class="help">{{ trans('installer::installer_messages.mail.host_help') }}</i>
            </div>

            <div class="col-4 mb-3">
                <label class="form-label required" for="MAIL_PORT">
                    {{ trans('installer::installer_messages.mail.port') }}
                </label>
                <div class="input-group">
                    <input type="number" id="MAIL_PORT" name="MAIL_PORT" class="form-control" value="{{ $screenData['MAIL_PORT'] }}">
                </div>
                <i class="help">{{ trans('installer::installer_messages.mail.port_help') }}</i>
            </div>
        </div>

        <div class="row">
            <div class="col-4 mb-3">
                <label class="form-label required" for="MAIL_FROM_ADDRESS">
                    {{ trans('installer::installer_messages.mail.from_address') }}
                </label>
                <div class="input-group">
                    <input type="text" id="MAIL_FROM_ADDRESS" name="MAIL_FROM_ADDRESS" class="form-control" value="{{ $screenData['MAIL_FROM_ADDRESS'] }}">
                </div>
            </div>
            <div class="col-4 mb-3">
                <label class="form-label" for="MAIL_FROM_NAME">
                    {{ trans('installer::installer_messages.mail.from_name') }}
                </label>
                <div class="input-group">
                    <input type="text" id="MAIL_FROM_NAME" name="MAIL_FROM_NAME" class="form-control" value="{{ $screenData['MAIL_FROM_NAME'] }}">
                </div>
                <i class="help">{{ trans('installer::installer_messages.mail.from_name_help') }}</i>
            </div>
            <div class="col-4 mb-3">
                <label class="form-label required" for="MAIL_DEBUG_TO">
                    {{ trans('installer::installer_messages.mail.debug_to') }}
                </label>
                <div class="input-group">
                    <input type="text" id="MAIL_DEBUG_TO" name="MAIL_DEBUG_TO" class="form-control" value="{{ $screenData['MAIL_DEBUG_TO'] }}">
                </div>
                <i class="help">{{ trans('installer::installer_messages.mail.debug_to_help') }}</i>
            </div>
        </div>

        <div class="alert alert-warning">{{ trans('installer::installer_messages.mail.admin_help') }}</div>

        <div class="row">
            <div class="col-3 mb-3">
                <label class="form-label" for="MAIL_USERNAME">
                    {{ trans('installer::installer_messages.mail.username') }}
                </label>
                <input type="text" id="MAIL_USERNAME" name="MAIL_USERNAME" class="form-control" value="{{ $screenData['MAIL_USERNAME'] }}">
            </div>
            <div class="col-3 mb-3">
                <label class="form-label" for="MAIL_PASSWORD">
                    {{ trans('installer::installer_messages.mail.password') }}
                </label>
                <input type="password" id="MAIL_PASSWORD" name="MAIL_PASSWORD" class="form-control" value="{{ $screenData['MAIL_PASSWORD'] }}">
            </div>
            <div class="col-3 mb-3">
                <label class="form-label" for="MAIL_PASSWORD_confirmation">
                    {{ trans('installer::installer_messages.mail.password_confirmation') }}
                </label>
                <input type="text" id="MAIL_PASSWORD_confirmation" name="MAIL_PASSWORD_confirmation" class="form-control">
            </div>
            <div class="col-3 mb-3">
                <label class="form-label" for="MAIL_ENCRYPTION">
                    {{ trans('installer::installer_messages.mail.encryption') }}
                </label>
                <input type="password" id="MAIL_ENCRYPTION" name="MAIL_ENCRYPTION" class="form-control" value="{{ $screenData['MAIL_ENCRYPTION'] }}">
            </div>
        </div>

        <div class="float-left">
            <a class="btn btn-success" onclick="checkConnexion();return false">
                {{ trans('installer::installer_messages.check') }}
            </a>
        </div>
        
        <div class="modal-footer">
            <div class="buttons">
                <a class="btn btn-primary" onclick="checkEnv();return false">
                    {{ trans('installer::installer_messages.next') }}
                </a>
            </div>
        </div>
        <label class="required">{{ trans('installer::installer_messages.compulsory_fields') }}</label>
    </form>
    <script>
        function checkEnv() {
            $.easyAjax({
                url: "{!! route('LaravelInstaller::mailSave') !!}",
                type: "POST",
                data: $("#env-form").serialize(),
                container: "#env-form",
                messagePosition: "inline"
            });
        }

        function checkConnexion() {
            var data = $("#env-form").serialize();
            $.easyAjax({
                type: 'POST',
                dataType: 'json',
                url: "{!! route('LaravelInstaller::mailTest') !!}",
                data: data,
                messagePosition: "toastr"
            });
        }
    </script>
@stop
