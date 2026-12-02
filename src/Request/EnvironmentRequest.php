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
            'default_language'                          => 'required',
            'application_name'                          => 'required',
            'crypting_key'                              => 'required|regex:/^[A-Za-z0-9]{16}$/',
            'init_crypting_vector'                      => 'required|regex:/^[0-9]{16}$/',
            'application_admin_id'                      => 'required|string|min:3',
            'application_admin_mail'                    => 'required|email',
            'application_admin_password'                => [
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
        'application_name' => __('installer::installer_messages.environment.application_name'),
        'crypting_key'     => __('installer::installer_messages.environment.crypting_key'),
        'init_crypting_vector' => __('installer::installer_messages.environment.init_crypting_vector'),
        'application_admin_id' => __('installer::installer_messages.environment.application_admin_id'),
        'application_admin_mail' => __('installer::installer_messages.environment.application_admin_mail'),
        'application_admin_password' => __('installer::installer_messages.environment.application_admin_password'),
    ];
}

}
