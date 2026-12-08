<?php

namespace Chtidom\LaravelEasyInstaller\Request;



class DatabaseRequest extends CoreRequest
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
            'DB_HOST'           => 'required',
            'DB_PORT'           => 'required|integer',
            'db_admin'          => 'required',
            'db_admin_password' => [
                'required',
                'confirmed'
            ],
            'DB_DATABASE'       => 'required',
            'DB_USERNAME'       => 'required',
            'DB_PASSWORD'       => [
                'required',
                'confirmed'
            ],
            'DB_DATABASE_RESERVATION'   => 'required',
            'DB_USERNAME_RESERVATION'   => 'required',
            'DB_PASSWORD_RESERVATION'   => [
                'required',
                'confirmed'
            ],
            'FILL_DATABASE'     => 'nullable|in:0,1',
        ];
    }

    public function attributes(){
        return [
            'DB_HOST'           => __('installer::installer_messages.database.host'),
            'DB_PORT'           => __('installer::installer_messages.database.port'),
            'db_admin'          => __('installer::installer_messages.database.admin'),
            'db_admin_password' => __('installer::installer_messages.database.admin_password'),
            'DB_DATABASE'       => __('installer::installer_messages.database.cfms_db'),
            'DB_USERNAME'       => __('installer::installer_messages.database.cfms_username'),
            'DB_PASSWORD'       => __('installer::installer_messages.database.cfms_password') ,
            'DB_DATABASE_RESERVATION'   => __('installer::installer_messages.database.booked_db'),
            'DB_USERNAME_RESERVATION'   => __('installer::installer_messages.database.booked_username'),
            'DB_PASSWORD_RESERVATION'   => __('installer::installer_messages.database.booked_password'),
        ];
    }

}
