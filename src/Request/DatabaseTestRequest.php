<?php

namespace Chtidom\LaravelEasyInstaller\Request;



class DatabaseTestRequest extends CoreRequest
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
        ];
    }

    public function attributes(){
        return [
            'DB_HOST'           => __('installer::installer_messages.database.host'),
            'DB_PORT'           => __('installer::installer_messages.database.port'),
            'db_admin'          => __('installer::installer_messages.database.admin'),
            'db_admin_password' => __('installer::installer_messages.database.admin_password'),
        ];
    }

}
