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
                        <input type="text" id="DB_HOST" name="DB_HOST" class="form-control test-connexion" value="{{ $screenData['DB_HOST'] }}">
                        <i class="help">{{ trans('installer::installer_messages.database.host_help') }}</i>
                    </div>

                    <div class="col-4 mb-3">
                        <label class="form-label required" for="DB_PORT">
                            {{ trans('installer::installer_messages.database.port') }}
                        </label>
                        <input type="number" id="DB_PORT" name="DB_PORT" class="form-control test-connexion" value="{{ $screenData['DB_PORT'] }}">
                        <i class="help">{{ trans('installer::installer_messages.database.port_help') }}</i>
                    </div>
                    <div class="col-4 mb-3">
                        <label class="form-label required" for="db_admin">
                            {{ trans('installer::installer_messages.database.admin') }}
                        </label>
                        <input type="text" id="db_admin" name="db_admin" class="form-control test-connexion">
                    </div>
                </div>
                <div class="row"> 
                    <div class="col-4 mb-3">
                        <label class="form-label required" for="db_admin_password">
                            {{ trans('installer::installer_messages.database.admin_password') }}
                        </label>
                        <input type="password" id="db_admin_password" name="db_admin_password" class="form-control test-connexion">
                    </div>
                    <div class="col-4 mb-3">
                        <label class="form-label required" for="db_admin_password_confirmation">
                            {{ trans('installer::installer_messages.database.admin_password_confirmation') }}
                        </label>
                        <input type="password" id="db_admin_password_confirmation" name="db_admin_password_confirmation" class="form-control test-connexion">
                    </div>
                    <div class="col-4 text-end">
                        <a class="btn btn-success" onclick="checkConnexion();return false">
                            {{ trans('installer::installer_messages.check') }}
                        </a>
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

        <div id="progress-zone" class="mt-3" hidden>
            <div class="progress">
                <div id="progress-bar" class="progress-bar" role="progressbar" style="width:0%"></div>
            </div>
            <small id="progress-msg" class="text-muted"></small>
        </div>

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
        var polling = false;

        function checkEnv() {
            if (polling) return;
            var data = $("#env-form").serialize();

            // 1. Sauvegarde du .env (le serveur ne doit pas y écrire db_admin*)
            $.post("{!! route('LaravelInstaller::databaseSave') !!}", data)
                .done(function () {
                    // 2. Lancement de la création
                    $.post("{!! route('LaravelInstaller::databaseCreate') !!}", data)
                        .done(function () {
                            polling = true;
                            $('#progress-zone').prop('hidden', false);
                            poll();
                        })
                        .fail(showError);
                })
                .fail(showError);
        }

        function poll() {
            $.getJSON("{!! route('LaravelInstaller::databaseStatus') !!}", function (s) {
                $('#progress-msg').text(s.message || '');
                $('#progress-bar').css('width', (s.percent || 0) + '%');

                if (s.state === 'running' || s.state === 'idle') {
                    setTimeout(poll, 1000);
                } else if (s.state === 'error') {
                    polling = false;
                    $.showToastr(s.message, 'error');
                } else { // done
                    $.post("{!! route('LaravelInstaller::databaseReset') !!}").always(function () {
                        window.location.href = "{!! route('LaravelInstaller::ldap') !!}"; 
                    });
                }
            }).fail(function () {
                setTimeout(poll, 2000); // coupure brève (restart php-fpm, etc.)
            });
        }

        function showError(xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Erreur inattendue';
            $.showToastr(msg, 'error');
        }

        function checkConnexion() {
            var data = $("#env-form").serialize();
            $.easyAjax({
                type: 'POST',
                dataType: 'json',
                url: "{!! route('LaravelInstaller::databaseTest') !!}",
                data: data,
                messagePosition: "toastr"
            });
        }
    </script>
@endsection