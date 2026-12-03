<?php

namespace Chtidom\LaravelEasyInstaller\Request;



class EnvironmentRequest extends CoreRequest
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
            'APP_LANGUAGE'      => 'required',
            'APP_NAME'          => 'required',
            'ENCRYPTION_KEY'    => 'required|regex:/^[A-Za-z0-9]{16}$/',
            'ENCRYPTION_IV'     => 'required|regex:/^[0-9]{16}$/',
            'ADMIN_LOGIN'       => 'required|string|min:3',
            'ADMIN_EMAIL'       => 'required|email',
            'ADMIN_PASSWORD'    => [
                'required',
                'min:8',
                'regex:/[a-z]/',  // Must contain at least one lowercase letter
                'regex:/[A-Z]/',  // Must contain at least one uppercase letter
                'regex:/[0-9]/',  // Must contain at least one number
                'regex:/[@$!%*#?&]/', // Must contain a special character
                'confirmed'
            ]
        ];
    }

    public function attributes()
    {
        return [
            'APP_NAME'          => __('installer::installer_messages.environment.application_name'),
            'ENCRYPTION_KEY'    => __('installer::installer_messages.environment.crypting_key'),
            'ENCRYPTION_IV'     => __('installer::installer_messages.environment.init_crypting_vector'),
            'ADMIN_LOGIN'       => __('installer::installer_messages.environment.application_admin_id'),
            'ADMIN_EMAIL'       => __('installer::installer_messages.environment.application_admin_mail'),
            'ADMIN_PASSWORD'    => __('installer::installer_messages.environment.application_admin_password'),
        ];
    }

}
