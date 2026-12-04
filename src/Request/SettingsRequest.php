<?php

namespace Chtidom\LaravelEasyInstaller\Request;



class SettingsRequest extends CoreRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */

    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'SHOW_DISABLED_MENUS'           => 'nullable',
            'TRANSACTION_INTERVAL'          => 'required|integer',
            'TIME_TO_SELECT_CREDIT'         => 'required|integer',
            'DELAY_BEFORE_LOGOUT'           => 'required|integer',
            'TIMELAPSE_START'               => [
                'required_with:TIMELAPSE_END,TIMELAPSE_REDUCTION_FACTOR',
                'regex:/^([01]\d|2[0-3]):([0-5][05])$/'
            ],
            'TIMELAPSE_END'                 => [
                'required_with:TIMELAPSE_START,TIMELAPSE_REDUCTION_FACTOR',
                'regex:/^([01]\d|2[0-3]):([0-5][05])$/'
            ],
            'TIMELAPSE_REDUCTION_FACTOR'    => 'required_with:TIMELAPSE_END,TIMELAPSE_START|integer',
            'DELAY_START'                   => [
                'required_with:DELAY_REDUCTION_FACTOR',
                'regex:/^([01]\d|2[0-3]):([0-5][05])$/'
            ],
            'DELAY_REDUCTION_FACTOR'        => 'required_with:DELAY_START|integer',
            'BILLING_MODE'                  => 'required',
            'BILLING_MIN_BOOKING'           => "required_if:BILLING_MODE,'reservation'|integer",
            'RESERVATION_DEFAULT_LANGUAGE'  => "required|string",
            'RESERVATION_DEFAULT_TIMEZONE'  => "required|string"
        ];
    }

    public function attributes()
    {
        return [
            'TRANSACTION_INTERVAL'          =>__('installer::installer_messages.settings.transaction_interval'),
            'TIME_TO_SELECT_CREDIT'         =>__('installer::installer_messages.settings.time_to_select_credit'),
            'DELAY_BEFORE_LOGOUT'           =>__('installer::installer_messages.settings.delay_before_logout'),
            'TIMELAPSE_START'               =>__('installer::installer_messages.settings.timelapse_start'),
            'TIMELAPSE_END'                 =>__('installer::installer_messages.settings.timelapse_end'),
            'TIMELAPSE_REDUCTION_FACTOR'    =>__('installer::installer_messages.settings.timelapse_reduction_factor'),
            'DELAY_START'                   =>__('installer::installer_messages.settings.delay_start'),
            'DELAY_REDUCTION_FACTOR'        =>__('installer::installer_messages.settings.delay_reduction_factor'),
            'BILLING_MODE'                  =>__('installer::installer_messages.settings.billing_mode'),
            'BILLING_MIN_BOOKING'           =>__('installer::installer_messages.settings.billing_min_booking'),
            'RESERVATION_DEFAULT_LANGUAGE'  =>__('installer::installer_messages.settings.reservation_default_language'),
            'RESERVATION_DEFAULT_TIMEZONE'  =>__('installer::installer_messages.settings.reservation_default_timezone'),
        ];
    }

}
