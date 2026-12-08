@extends('installer::layouts.master')

@section('title', trans('installer::installer_messages.ldap.title'))
@section('container')
    <form method="post" action="{{ route('LaravelInstaller::environmentSave') }}" id="env-form">
        @csrf()
        <div class="row">
            <div class="col-3 mb-3">
                <label class="form-label required" for="LDAP_HOST">
                    {{ trans('installer::installer_messages.ldap.host') }}
                </label>
                <input type="text" id="LDAP_HOST" name="LDAP_HOST" class="form-control" value="{{ $screenData['LDAP_HOST'] }}">
            </div>
            <div class="col-3 mb-3">
                <label class="form-label required" for="LDAP_PORT">
                    {{ trans('installer::installer_messages.ldap.port') }}
                </label>
                <input type="number" id="LDAP_PORT" name="LDAP_PORT" class="form-control" value="{{ $screenData['LDAP_PORT'] }}">
            </div>
            <div class="col-3 mb-3">
                <label class="form-label required" for="LDAP_PROTOCOL">
                    {{ trans('installer::installer_messages.ldap.protocol') }}
                </label>
                <select id="LDAP_PROTOCOL" name="LDAP_PROTOCOL" class="form-control">
                    <option value="ldap" @if($screenData['LDAP_PROTOCOL'] == 'ldap') selected @endif>LDAP</option>
                    <option value="ldaps" @if($screenData['LDAP_PROTOCOL'] == 'ldaps') selected @endif>LDAPS</option>
                </select>
            </div>
            <div class="col-3 mb-3">
                <label class="form-label required" for="LDAP_PROTOCOL_VERSION">
                    {{ trans('installer::installer_messages.ldap.version') }}
                </label>
                <input type="number" id="LDAP_PROTOCOL_VERSION" name="LDAP_PROTOCOL_VERSION" class="form-control" value="{{ $screenData['LDAP_PROTOCOL_VERSION'] }}">
            </div>
        </div>
        <div class="row">
            <div class="col-4 mb-3">
                <label class="form-label" for="LDAP_GROUP">
                    {{ trans('installer::installer_messages.ldap.group') }}
                </label>
                <input type="text" id="LDAP_GROUP" name="LDAP_GROUP" class="form-control" value="{{ $screenData['LDAP_GROUP'] }}">
            </div>
            <div class="col-4 mb-3">
                <label class="form-label required" for="LDAP_BASE_NAME">
                    {{ trans('installer::installer_messages.ldap.basename') }}
                </label>
                <input type="text" id="LDAP_BASE_NAME" name="LDAP_BASE_NAME" class="form-control" value="{{ $screenData['LDAP_BASE_NAME'] }}">
            </div>
            <div class="col-4 mb-3">
                <label class="form-label" for="LDAP_IGNORE_CERT">
                    <input type="checkbox" id="LDAP_IGNORE_CERT" name="LDAP_IGNORE_CERT" @checked($screenData["LDAP_IGNORE_CERT"])>
                    {{ trans('installer::installer_messages.ldap.ignore_certificat') }}
                </label>
            </div>
        </div>
        <div class="alert alert-warning">{{ trans('installer::installer_messages.ldap.admin_username_help') }}</div>
        <div class="row">
            <div class="col-4 mb-3">
                <label class="form-label" for="LDAP_ADMIN_USERNAME">
                    {{ trans('installer::installer_messages.ldap.admin_username') }}
                </label>
                <input type="text" id="LDAP_ADMIN_USERNAME" name="LDAP_ADMIN_USERNAME" class="form-control" value="{{ $screenData['LDAP_ADMIN_USERNAME'] }}">
            </div>
            <div class="col-4 mb-3">
                <label class="form-label" for="LDAP_ADMIN_PASSWORD">
                    {{ trans('installer::installer_messages.ldap.admin_password') }}
                </label>
                <input type="password" id="LDAP_ADMIN_PASSWORD" name="LDAP_ADMIN_PASSWORD" class="form-control" value="{{ $screenData['LDAP_ADMIN_PASSWORD'] }}">
            </div>
            <div class="col-4 mb-3">
                <label class="form-label" for="LDAP_ADMIN_PASSWORD_confirmation">
                    {{ trans('installer::installer_messages.ldap.admin_password_confirmation') }}
                </label>
                <input type="password" id="LDAP_ADMIN_PASSWORD_confirmation" name="LDAP_ADMIN_PASSWORD_confirmation" class="form-control" value="{{ $screenData['LDAP_ADMIN_PASSWORD'] }}">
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
@endsection

@section('scripts')
    <script>
        function checkEnv() {
            $.easyAjax({
                url: "{!! route('LaravelInstaller::ldapSave') !!}",
                type: "POST",
                data: $("#env-form").serialize(),
                container: "#env-form",
                messagePosition: "inline"
            });
        }

        function checkConnexion(){
            var baseName = $('#LDAP_BASE_NAME').val();
            var group = $('#LDAP_GROUP').val();
            var host = $('#LDAP_HOST').val();
            var port = $('#LDAP_PORT').val();
            var password = $('#LDAP_ADMIN_PASSWORD').val();
            var protocol = $('#LDAP_PROTOCOL').val();
            var user = $('#LDAP_ADMIN_USERNAME').val();
            var version = $('#LDAP_PROTOCOL_VERSION').val();

            toastr.options = {
                positionClass: 'toast-center-center'
            };

            if (!baseName || !host || !port || !protocol || !version) {
                var msg = "{{ trans('installer::installer_messages.ldap.test_not_possible') }}<br>{{ trans('installer::installer_messages.ldap.fill_in_all_required_fields')}}";
                $.showToastr(msg, "error");
                return;
            }

            var data = $("#env-form").serialize();
            console.log({data});

            $.easyAjax({
                type: 'POST',
                dataType: 'json',
                url: "{!! route('LaravelInstaller::ldapTest') !!}",
                data: data,
                messagePosition: "toastr"
            });
        }
    </script> 
@endsection