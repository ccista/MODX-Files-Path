/****** В файле скрипта *******/
$pathToFile = $modx->config['base_path'] . 'assets/prices_files/price.json';
$file = $modx->getOption('base_path', null, MODX_BASE_PATH) . 'assets/prices_files/prices.json';

/******  *******/
require_once dirname(__FILE__, 4) . '/index.php';

/******  *******/
define('MODX_API_MODE', true);
require_once $_SERVER['DOCUMENT_ROOT'] . '/index.php';
$modx->initialize('web');

/****** Положить в эту же папку *******/
$dom->save(__DIR__ . '/zdrav-lk.xml');
