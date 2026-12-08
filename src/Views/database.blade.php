@extends('installer::layouts.master')

@section('title', trans('installer::installer_messages.database.title'))
@section('container')
    <form method="post" action="{{ route('LaravelInstaller::databaseSave') }}" id="env-form">
        @csrf()
        <div class="alert alert-warning">{{ trans('installer::installer_messages.database.warning') }}</div>
        <fieldset>
            <legend><button
                type="button"
                class="toggle btn btn-primary"
                aria-expanded="true"
                aria-controls="content_server"
                >{{ trans('installer::installer_messages.database.server')}}</button></legend>
            <div id="content_server">
                <div class="row">
                    <div class="col-4 mb-3">
                        <label class="form-label required" for="DB_HOST">
                            {{ trans('installer::installer_messages.database.host') }}
                        </label>
                        <input type="text" id="DB_HOST" name="DB_HOST" class="form-control" value="{{ $screenData['DB_HOST'] }}">
                        <i class="help">{{ trans('installer::installer_messages.database.host_help') }}</i>
                    </div>

                    <div class="col-4 mb-3">
                        <label class="form-label required" for="DB_PORT">
                            {{ trans('installer::installer_messages.database.port') }}
                        </label>
                        <input type="number" id="DB_PORT" name="DB_PORT" class="form-control" value="{{ $screenData['DB_PORT'] }}">
                        <i class="help">{{ trans('installer::installer_messages.database.port_help') }}</i>
                    </div>
                    <div class="col-4 mb-3">
                        <label class="form-label required" for="db_admin">
                            {{ trans('installer::installer_messages.database.admin') }}
                        </label>
                        <input type="text" id="db_admin" name="db_admin" class="form-control">
                    </div>
                </div>
                <div class="row"> 
                    <div class="col mb-3">
                        <label class="form-label required" for="db_admin_password">
                            {{ trans('installer::installer_messages.database.admin_password') }}
                        </label>
                        <input type="password" id="db_admin_password" name="db_admin_password" class="form-control">
                    </div>
                    <div class="col mb-3">
                        <label class="form-label required" for="db_admin_password_confirmation">
                            {{ trans('installer::installer_messages.database.admin_password_confirmation') }}
                        </label>
                        <input type="password" id="db_admin_password_confirmation" name="db_admin_password_confirmation" class="form-control">
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend><button
                type="button"
                class="toggle btn btn-primary"
                aria-expanded="false"
                aria-controls="content_cfms"
                >{{ trans('installer::installer_messages.database.cfms')}}</button></legend>
            <div id="content_cfms" hidden>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label required" for="DB_DATABASE">
                            {{ trans('installer::installer_messages.database.cfms_db') }}
                        </label>
                        <input type="text" id="DB_DATABASE" name="DB_DATABASE" class="form-control" value="{{ $screenData['DB_DATABASE'] }}">
                    </div>
                    <div class="col mb-3">
                        <label class="form-label required" for="DB_USERNAME">
                            {{ trans('installer::installer_messages.database.cfms_username') }}
                        </label>
                        <input type="text" id="DB_USERNAME" name="DB_USERNAME" class="form-control" value="{{ $screenData['DB_USERNAME'] }}">
                        <i class="help">{{ trans('installer::installer_messages.database.cfms_username_help') }}</i>
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label required" for="DB_PASSWORD">
                            {{ trans('installer::installer_messages.database.cfms_password') }}
                        </label>
                        <input type="password" id="DB_PASSWORD" name="DB_PASSWORD" class="form-control" value="{{ $screenData['DB_PASSWORD'] }}">
                    </div>
                    <div class="col mb-3">
                        <label class="form-label required" for="DB_PASSWORD_confirmation">
                            {{ trans('installer::installer_messages.database.cfms_password_confirmation') }}
                        </label>
                        <input type="password" id="DB_PASSWORD_confirmation" name="DB_PASSWORD_confirmation" class="form-control" value="{{ $screenData['DB_PASSWORD'] }}">
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend><button
                type="button"
                class="toggle btn btn-primary"
                aria-expanded="false"
                aria-controls="content_booked"
                >{{ trans('installer::installer_messages.database.booked')}}</button></legend>
            <div id="content_booked" hidden>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label required" for="DB_DATABASE_RESERVATION">
                            {{ trans('installer::installer_messages.database.booked_db') }}
                        </label>
                        <input type="text" id="DB_DATABASE_RESERVATION" name="DB_DATABASE_RESERVATION" class="form-control" value="{{ $screenData['DB_DATABASE_RESERVATION'] }}">

                    </div>
                    <div class="col mb-3">
                        <label class="form-label required" for="DB_USERNAME_RESERVATION">
                            {{ trans('installer::installer_messages.database.booked_username') }}
                        </label>
                        <input type="text" id="DB_USERNAME_RESERVATION" name="DB_USERNAME_RESERVATION" class="form-control" value="{{ $screenData['DB_USERNAME_RESERVATION'] }}">
                        <i class="help">{{ trans('installer::installer_messages.database.booked_username_help') }}</i>
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label required" for="DB_PASSWORD_RESERVATION">
                            {{ trans('installer::installer_messages.database.booked_password') }}
                        </label>
                        <input type="password" id="DB_PASSWORD_RESERVATION" name="DB_PASSWORD_RESERVATION" class="form-control" value="{{ $screenData['DB_PASSWORD_RESERVATION'] }}">
                    </div>
                    <div class="col mb-3">
                        <label class="form-label required" for="DB_PASSWORD_RESERVATION_confirmation">
                            {{ trans('installer::installer_messages.database.booked_password_confirmation') }}
                        </label>
                        <input type="password" id="DB_PASSWORD_RESERVATION_confirmation" name="DB_PASSWORD_RESERVATION_confirmation" class="form-control" value="{{ $screenData['DB_PASSWORD_RESERVATION'] }}">
                    </div>
                </div>
            </div>
        </fieldset>

        <div class="row mt-2">
            <div class="col">
                <div class="checkbox-container">
                    <input type="hidden" name="FILL_DATABASE" value="0">
                    <input type="checkbox" name="FILL_DATABASE" id="FILL_DATABASE" value="1">
                    <label for="FILL_DATABASE">
                       {{ trans('installer::installer_messages.database.fill_with_data') }}
                    </label>
                </div>
            </div>
        </div>

        <div class="float-left">
            <a class="btn btn-success" onclick="checkConnexion();return false">
                {{ trans('installer::installer_messages.check') }}
            </a>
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
@endsection

@section('scripts')
    <script>
        function checkEnv() {
            var data = $("#env-form").serialize();
            console.log({data});
            $.easyAjax({
                url: "{!! route('LaravelInstaller::databaseSave') !!}",
                type: "POST",
                data: data,
                container: "#env-form",
                messagePosition: "inline"
            });
        }

        function checkConnexion() {
            var host  = $('#DB_HOST').val();
            var port  = $('#DB_PORT').val();
            var admin = $('#db_admin').val();

            toastr.options = { positionClass: 'toast-center-center' };

            if (!host || !port || !admin) {
                $.showToastr("{{ trans('installer::installer_messages.database.test_not_possible') }}", "error");
                return; // sans ça l'appel part quand même
            }

            $.easyAjax({
                type: 'POST',
                dataType: 'json',
                url: "{!! route('LaravelInstaller::databaseTest') !!}",
                data: $("#env-form").serialize(),
                messagePosition: "toastr"
            });
        }
    </script>
@endsection