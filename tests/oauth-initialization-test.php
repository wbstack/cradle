<?php

if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($path === '/backend/wiki/platformNginxInfo' && ($_GET['domain'] ?? '') === 'test.wikibase.cloud') {
        header('x-mw-backend-host: 127.0.0.1');
        return;
    }

    if (
        $path === '/w/api.php'
        && ($_GET['action'] ?? '') === 'wbstackPlatformOauthGet'
        && $_SERVER['HTTP_HOST'] === 'test.wikibase.cloud'
        && ($_POST['consumerName'] ?? '') === 'Cradle'
        && ($_POST['consumerVersion'] ?? '') === '1.0.0'
        && ($_POST['callbackUrlTail'] ?? '') === '/tools/cradle/api.php'
        && ($_POST['grants'] ?? '') === 'highvolume|editpage|createeditmovepage|rollback|delete'
    ) {
        header('Content-Type: application/json');
        echo json_encode(['wbstackPlatformOauthGet' => [
            'success' => 1,
            'data' => ['agent' => 'test-agent', 'consumerKey' => 'test-key', 'consumerSecret' => 'test-secret'],
        ]]);
        return;
    }

    http_response_code(404);
    return;
}

$_SERVER['SERVER_NAME'] = 'test.wikibase.cloud';
$_SERVER['SCRIPT_NAME'] = '/tools/cradle/api.php';
ob_start();
require __DIR__ . '/../public_html/api.php';
$response = json_decode(ob_get_clean(), true);

if ($response !== ['data' => 'ERROR']) {
    throw new RuntimeException('Unexpected Cradle API response');
}
if ($widar->oa->apiUrl !== 'https://test.wikibase.cloud/w/api.php') {
    throw new RuntimeException('Cradle OAuth is not configured for the current wiki API');
}
if ($widar->oa->mwOAuthUrl !== 'https://test.wikibase.cloud/w/index.php?title=Special:OAuth') {
    throw new RuntimeException('Cradle OAuth is not configured for the current wiki');
}
echo "Cradle OAuth initialization checks passed\n";
