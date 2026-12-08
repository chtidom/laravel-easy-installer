<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Chtidom\LaravelEasyInstaller\Helpers\EnvironmentManager;
use Chtidom\LaravelEasyInstaller\Request\LdapRequest;
use Illuminate\Routing\Controller;

class LdapController extends Controller
{

    /**
     * @var EnvironmentManager
     */
    protected $environmentManager;

    /**
     * @param EnvironmentManager $environmentManager
     */
    public function __construct(EnvironmentManager $environmentManager)
    {
        $this->environmentManager = $environmentManager;
    }

    /**
     * Migrate and seed the database.
     *
     * @return \Illuminate\View\View
     */
    public function getScreen()
    {
        $env        = $this->environmentManager->getEnvContent();
        $rows       = explode(PHP_EOL, $env);
        $wanted     = "LDAP_HOST|LDAP_PORT|LDAP_PROTOCOL|LDAP_PROTOCOL_VERSION|LDAP_BASE_NAME|LDAP_GROUP|LDAP_ADMIN_USERNAME|LDAP_ADMIN_PASSWORD|LDAP_IGNORE_CERT";
        $data       = preg_grep("/$wanted/i", $rows);
        $screenData = $this->environmentManager->parseEnvSettings($data);
        return view('installer::ldap', compact("screenData"));
    }
           
    /**
     * @param LdapRequest $request
     * @return string
     */
    public function save(LdapRequest $request)
    {
        // Modification du fichier env
        $message = $this->environmentManager->saveFile($request, "ldap");
        return $message;       
    }

    /**
	 * Tests the connection to the LDAP server during the installation
	 */
	public function test(LdapRequest $request) {
        try {

            if (!extension_loaded('ldap')) {
                return response()->json(['status' => 'fail', 'message' => "L'extension PHP ldap n'est pas installée."]);
            }

            $uri = sprintf('%s://%s:%d', $request->LDAP_PROTOCOL, $request->LDAP_HOST, $request->LDAP_PORT);
            if ($request->boolean('LDAP_IGNORE_CERT')) {
                ldap_set_option(null, LDAP_OPT_X_TLS_REQUIRE_CERT, LDAP_OPT_X_TLS_NEVER);
            }
            $conn = @ldap_connect($uri);
            if (!$conn) {
                return response()->json(['status' => 'fail', 'message' => "URI invalide : $uri"]);
            }

            ldap_set_option($conn, LDAP_OPT_PROTOCOL_VERSION, (int) $request->LDAP_PROTOCOL_VERSION);
            ldap_set_option($conn, LDAP_OPT_REFERRALS, 0);
            ldap_set_option($conn, LDAP_OPT_NETWORK_TIMEOUT, 5);

            $user = $request->LDAP_ADMIN_USERNAME;
            $pass = $request->LDAP_ADMIN_PASSWORD;

            // Bind : anonyme si aucun compte n'est saisi
            $bound = $this->bindAdmin($conn, (string) $request->LDAP_ADMIN_USERNAME, (string) $request->LDAP_ADMIN_PASSWORD, $request->LDAP_BASE_NAME);
            if (!$bound) {
                $msg = ldap_error($conn);
                @ldap_get_option($conn, LDAP_OPT_DIAGNOSTIC_MESSAGE, $diag);
                return response()->json([
                    'status'  => 'fail',
                    'message' => "Connexion/bind impossible : $msg" . ($diag ? " ($diag)" : ''),
                ]);
            }

            // Vérifie que la base DN existe
            $read = @ldap_read($conn, $request->LDAP_BASE_NAME, '(objectClass=*)', ['dn']);
            if (!$read) {
                return response()->json(['status' => 'fail', 'message' => 'Base DN introuvable : ' . ldap_error($conn)]);
            }

            // Vérifie le groupe s'il est renseigné
            if ($group = $request->LDAP_GROUP) {
                $filter = sprintf('(&(objectClass=*)(cn=%s))', ldap_escape($group, '', LDAP_ESCAPE_FILTER));
                $res    = @ldap_search($conn, $request->LDAP_BASE_NAME, $filter, ['dn']);
                if (!$res || ldap_count_entries($conn, $res) === 0) {
                    return response()->json(['status' => 'fail', 'message' => "Groupe « $group » introuvable."]);
                }
            }

            ldap_unbind($conn);

            return response()->json(['status' => 'success', 'message' => 'Connexion LDAP OK']);
        } catch (\Exception $e){
            return response()->json(['status' => 'error', 'message' => 'Connexion LDAP impossible à tester '.$e->getMessage()]);
        }
	}

    private function bindAdmin($conn, string $user, string $pass, string $baseDn): bool
    {
        if ($user === '') {
            return @ldap_bind($conn);                       // anonyme
        }

        // DN complet (contient "=") ou UPN Active Directory (contient "@")
        if (str_contains($user, '=') || str_contains($user, '@')) {
            return @ldap_bind($conn, $user, $pass);
        }

        // Simple identifiant : on tente les formes usuelles
        $u = ldap_escape($user, '', LDAP_ESCAPE_DN);
        foreach (["uid=$u,$baseDn", "cn=$u,$baseDn", "cn=$u,cn=Users,$baseDn"] as $dn) {
            if (@ldap_bind($conn, $dn, $pass)) {
                return true;
            }
        }
        return false;
    }
}
