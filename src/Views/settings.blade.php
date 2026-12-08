@extends('installer::layouts.master')

@section('title', trans('installer::installer_messages.settings.title'))

@section("style")
<style>
/* Quand le switch est coché (Réservation) */
.d-flex:has(#BILLING_MODE:checked) label[for="BILLING_MODE"]:last-child {
    color: #0d6efd;
    font-weight: 600;
}

/* Quand il est décoché (Consommation) */
.d-flex:has(#BILLING_MODE:not(:checked)) label[for="BILLING_MODE"]:first-child {
    color: #0d6efd;
    font-weight: 600;
}
</style>
@endsection

@section('container')
    <form method="post" action="{{ route('LaravelInstaller::environmentSave') }}" id="env-form">
        @csrf()
        <fieldset>
            <legend><button
                type="button"
                class="toggle btn btn-primary"
                aria-expanded="true"
                aria-controls="content_cfms"
                >{{ trans('installer::installer_messages.database.cfms')}}</button></legend>
            <div id="content_cfms">
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label" for="SHOW_DISABLED_MENUS">
                            <input type="checkbox" id="SHOW_DISABLED_MENUS" name="SHOW_DISABLED_MENUS" @checked($screenData["SHOW_DISABLED_MENUS"])>
                            {{ trans('installer::installer_messages.settings.show_disabled_menus') }}
                        </label>
                    </div>
                </div>

                <div class="alert alert-info">{{ trans('installer::installer_messages.settings.reduced_prices') }}</div>

                <div class="row">
                    <div class="col"><b><u>{{ trans('installer::installer_messages.settings.timelapse_tariff') }}</u></b></div>
                </div>

                <div class="row">
                    <div class="col-4 mb-3">
                        <label class="form-label" for="TIMELAPSE_START">
                            {{ trans('installer::installer_messages.settings.timelapse_start') }}
                        </label>
                        <div class="input-group">
                            <input type="text" id="TIMELAPSE_START" name="TIMELAPSE_START" class="form-control" value="{{ $screenData['TIMELAPSE_START'] }}">
                        </div>
                        <i class="help">{{ trans('installer::installer_messages.settings.timelapse_start_help') }}</i>
                    </div>

                    <div class="col-4 mb-3">
                        <label class="form-label" for="TIMELAPSE_END">
                            {{ trans('installer::installer_messages.settings.timelapse_end') }}
                        </label>
                        <div class="input-group">
                            <input type="text" id="TIMELAPSE_END" name="TIMELAPSE_END" class="form-control" value="{{ $screenData['TIMELAPSE_END'] }}">
                        </div>
                        <i class="help">{{ trans('installer::installer_messages.settings.timelapse_end_help') }}</i>
                    </div>

                    <div class="col-4 mb-3">
                        <label class="form-label" for="TIMELAPSE_REDUCTION_FACTOR">
                            {{ trans('installer::installer_messages.settings.timelapse_reduction_factor') }}
                        </label>
                        <div class="input-group">
                            <input type="number" id="TIMELAPSE_REDUCTION_FACTOR" name="TIMELAPSE_REDUCTION_FACTOR" class="form-control" value="{{ $screenData['TIMELAPSE_REDUCTION_FACTOR'] }}">
                        </div>
                        <i class="help">{{ trans('installer::installer_messages.settings.timelapse_reduction_factor_help') }}</i>
                    </div>
                </div>

                <div class="row">
                    <div class="col"><b><u>{{ trans('installer::installer_messages.settings.delay_min_tariff') }}</u></b></div>
                </div>

                <div class="row">
                    <div class="col-4 mb-3">
                        <label class="form-label" for="DELAY_START">
                            {{ trans('installer::installer_messages.settings.delay_start') }}
                        </label>
                        <div class="input-group">
                            <input type="text" id="DELAY_START" name="DELAY_START" class="form-control" value="{{ $screenData['DELAY_START'] }}">
                        </div>
                    </div>

                    <div class="col-4 mb-3">
                        <label class="form-label" for="DELAY_REDUCTION_FACTOR">
                            {{ trans('installer::installer_messages.settings.delay_reduction_factor') }}
                        </label>
                        <div class="input-group">
                            <input type="number" id="DELAY_REDUCTION_FACTOR" name="DELAY_REDUCTION_FACTOR" class="form-control" value="{{ $screenData['DELAY_REDUCTION_FACTOR'] }}">
                        </div>
                        <i class="help">{{ trans('installer::installer_messages.settings.delay_reduction_factor_help') }}</i>
                    </div>
                </div>

                <div class="row">
                    <div class="col"><b><u>{{ trans('installer::installer_messages.settings.billing_mode') }}</u></b></div>
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <div class="d-inline-flex align-items-center gap-3 px-3 py-2 bg-light rounded border">
                            <div class="d-flex align-items-center">
                                <label class="form-check-label" for="BILLING_MODE">
                                    {{ trans('installer::installer_messages.settings.billing_mode_consumption') }}
                                </label>

                                <input
                                    type="hidden"
                                    name="BILLING_MODE"
                                    value="consumption"
                                >

                                <div class="form-check form-switch mx-4">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="BILLING_MODE"
                                        name="BILLING_MODE"
                                        value="reservation"  
                                        @checked($screenData["BILLING_MODE"] == "reservation")
                                    >
                                </div>

                                <label class="form-check-label" for="BILLING_MODE">
                                    {{ trans('installer::installer_messages.settings.billing_mode_reservation') }}
                                </label>
                            </div>
                        </div>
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
                    <div class="col-4 mb-3">
                        <label class="form-label required" for="RESERVATION_DEFAULT_TIMEZONE">
                            {{ trans('installer::installer_messages.settings.reservation_default_timezone') }}
                        </label>
                        <select id="RESERVATION_DEFAULT_TIMEZONE" name="RESERVATION_DEFAULT_TIMEZONE" class="form-control">
                            @foreach ($arTimezones ?? [] as $value => $zone)
                            <option value="{{ $value }}" @if($screenData['RESERVATION_DEFAULT_TIMEZONE'] == $value) selected @endif>{{ $zone }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-4 mb-3">
                        <label class="form-label required" for="RESERVATION_DEFAULT_LANGUAGE">
                            {{ trans('installer::installer_messages.settings.reservation_default_language') }}
                        </label>
                        <select id="RESERVATION_DEFAULT_LANGUAGE" name="RESERVATION_DEFAULT_LANGUAGE" class="form-control">
                            <option value="fr_cfms" @if($screenData['RESERVATION_DEFAULT_LANGUAGE'] == 'fr_cfms') selected @endif>{{ trans('installer::installer_messages.french') }}</option>
                            <option value="en_cfms" @if($screenData['RESERVATION_DEFAULT_LANGUAGE'] == 'en_cfms') selected @endif>{{ trans('installer::installer_messages.english') }}</option>
                        </select>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend><button
                type="button"
                class="toggle btn btn-primary"
                aria-expanded="false"
                aria-controls="content_java_client"
                >{{ trans('installer::installer_messages.settings.java_client.title')}}</button></legend>
            <div id="content_java_client" hidden>
                <div class="row">
                    <div class="col-4 mb-3">
                        <label class="form-label" for="TRANSACTION_INTERVAL">
                            {{ trans('installer::installer_messages.settings.java_client.transaction_interval') }}
                        </label>
                        <div class="input-group">
                            <input type="number" id="TRANSACTION_INTERVAL" name="TRANSACTION_INTERVAL" class="form-control" value="{{ $screenData['TRANSACTION_INTERVAL'] }}">
                        </div>
                        <i class="help">{{ trans('installer::installer_messages.settings.java_client.transaction_interval_help') }}</i>
                    </div>

                    <div class="col-4 mb-3">
                        <label class="form-label" for="TIME_TO_SELECT_CREDIT">
                            {{ trans('installer::installer_messages.settings.java_client.time_to_select_credit') }}
                        </label>
                        <div class="input-group">
                            <input type="number" id="TIME_TO_SELECT_CREDIT" name="TIME_TO_SELECT_CREDIT" class="form-control" value="{{ $screenData['TIME_TO_SELECT_CREDIT'] }}">
                        </div>
                        <i class="help">{{ trans('installer::installer_messages.settings.java_client.time_to_select_credit_help') }}</i>
                    </div>

                    <div class="col-4 mb-3">
                        <label class="form-label" for="DELAY_BEFORE_LOGOUT">
                            {{ trans('installer::installer_messages.settings.java_client.delay_before_logout') }}
                        </label>
                        <div class="input-group">
                            <input type="number" id="DELAY_BEFORE_LOGOUT" name="DELAY_BEFORE_LOGOUT" class="form-control" value="{{ $screenData['DELAY_BEFORE_LOGOUT'] }}">
                        </div>
                        <i class="help">{{ trans('installer::installer_messages.settings.java_client.delay_before_logout_help') }}</i>
                    </div>
                </div>
            </div>
        </fieldset>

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
        function checkEnv() {
            $.easyAjax({
                url: "{!! route('LaravelInstaller::settingsSave') !!}",
                type: "POST",
                data: $("#env-form").serialize(),
                container: "#env-form",
                messagePosition: "toastr"
            });
        }
    </script>
@endsection
