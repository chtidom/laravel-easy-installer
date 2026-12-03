<?php

namespace Chtidom\LaravelEasyInstaller\Request;



class LdapRequest extends CoreRequest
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
            'LDAP_HOST'             => 'required',
            'LDAP_PORT'             => 'required|integer',
            'LDAP_PROTOCOL'         => 'required',
            'LDAP_PROTOCOL_VERSION' => 'required|integer',
            'LDAP_BASE_NAME'        => 'required',
            'LDAP_ADMIN_USERNAME'   => 'required_with:LDAP_ADMIN_PASSWORD',
            'LDAP_ADMIN_PASSWORD'   => [
                'required_with:LDAP_ADMIN_USERNAME',
                'confirmed'
            ],
            'LDAP_GROUP'            => "nullable"
        ];
    }

    public function attributes(){
        return [
            'LDAP_HOST'             => __('installer::installer_messages.ldap.host'),
            'LDAP_PORT'             => __('installer::installer_messages.ldap.port'),
            'LDAP_PROTOCOL'         => __('installer::installer_messages.ldap.protocol'),
            'LDAP_PROTOCOL_VERSION' => __('installer::installer_messages.ldap.version'),
            'LDAP_BASE_NAME'        => __('installer::installer_messages.ldap.basename'),
            'LDAP_ADMIN_USERNAME'   => __('installer::installer_messages.ldap.admin_username'),
            'LDAP_ADMIN_PASSWORD'   => __('installer::installer_messages.ldap.admin_password'),
        ];
    }

}
