<?php

namespace Chtidom\LaravelEasyInstaller\Request;



class MailRequest extends CoreRequest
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
            'MAIL_MAILER'        => 'required|string',
            'MAIL_HOST'          => 'required|string',
            'MAIL_PORT'          => 'required|integer',
            'MAIL_USERNAME'      => 'required_with:MAIL_PASSWORD',
            'MAIL_PASSWORD'      => 'required_with:MAIL_USERNAME|confirmed',
            'MAIL_ENCRYPTION'    => 'nullable',
            'MAIL_FROM_ADDRESS'  => 'required|string',
            'MAIL_FROM_NAME'     => 'nullable',
            'MAIL_DEBUG_TO'      => "required|email",
        ];
    }

    public function attributes()
    {
        return [
            'MAIL_MAILER'       =>__('installer::installer_messages.mail.mailer'),
            'MAIL_HOST'         =>__('installer::installer_messages.mail.host'),
            'MAIL_PORT'         =>__('installer::installer_messages.mail.port'),
            'MAIL_USERNAME'     =>__('installer::installer_messages.mail.username'),
            'MAIL_PASSWORD'     =>__('installer::installer_messages.mail.password'),
            'MAIL_ENCRYPTION'   =>__('installer::installer_messages.mail.encryption'),
            'MAIL_FROM_ADDRESS' =>__('installer::installer_messages.mail.from_address'),
            'MAIL_FROM_NAME'    =>__('installer::installer_messages.mail.from_name'),
            'MAIL_DEBUG_TO'     =>__('installer::installer_messages.mail.debug_to'),
        ];
    }

}
