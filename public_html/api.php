<?PHP

#error_reporting(E_ERROR|E_CORE_ERROR|E_COMPILE_ERROR|E_ALL);
#ini_set('display_errors', 'On');

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../vendor/wbstack/magnustools/public_html/php/WbstackMagnusOauth.php';

function get_config() {
	// $js = file_get_contents('config.js');
	// $js = str_replace ( "\n" , ' ' , $js ) ;
	// $js = preg_replace ( '|^.*let +config\s*=\s*|' , '' , $js ) ;
	// $js = preg_replace ( '|\s*;\s*$|' , '' , $js ) ;
	// $j = json_decode($js) ;

	$s = $_SERVER['SERVER_NAME'];
	$j = [
		'source_page' => 'Project:Cradle',
		'wikibase_url' => "https://${s}/wiki/",
		'api' => "https://${s}/w/api.php",
		'wikibase_api' => "https://${s}/w/api.php",
		'oauth_url' => "https://${s}/w/index.php?title=Special:OAuth",
		'cradle_url' => "https://${s}/tools/cradle/",
		'cradle_api' => "https://${s}/tools/cradle/api.php",
		'vue_components_base_url' => "https://${s}/tools/cradle/resources/vue/",
	];
	$j = json_decode( json_encode( $j ) );// Convert to object
	return $j ;
}


$config = get_config() ;
$oauth_url = $config->oauth_url ;
WbstackMagnusOauth::setOauthDetails(
	'Cradle',
	'1.0.0',
	[ 'highvolume', 'editpage', 'createeditmovepage', 'rollback', 'delete' ],
	'/tools/cradle/api.php'
);
$oauth_params = WbstackMagnusOauth::getOauthParams( 'cradle', '/tools/cradle' );
$widar = new Toolforge\Widar ( 'cradle' , $oauth_url , $oauth_params ) ;
$widar->attempt_verification_auto_forward ( $config->cradle_url ) ;
$widar->authorization_callback = $config->cradle_api ;
try {
	if ( $widar->render_reponse ( true ) ) exit ( 0 ) ;
} catch ( Exception $e ) {

}
print json_encode ( ['data'=>'ERROR'] ) ;

?>