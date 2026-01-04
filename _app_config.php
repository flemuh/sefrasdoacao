<?php
/**
 * @package SEFRASDOACAO
 *
 * APPLICATION-WIDE CONFIGURATION SETTINGS
 *
 * This file contains application-wide configuration settings.  The settings
 * here will be the same regardless of the machine on which the app is running.
 *
 * This configuration should be added to version control.
 *
 * No settings should be added to this file that would need to be changed
 * on a per-machine basic (ie local, staging or production).  Any
 * machine-specific settings should be added to _machine_config.php
 */

/**
 * APPLICATION ROOT DIRECTORY
 * If the application doesn't detect this correctly then it can be set explicitly
 */
if (!GlobalConfig::$APP_ROOT) GlobalConfig::$APP_ROOT = realpath("./");

/**
 * check is needed to ensure asp_tags is not enabled
 */
if (ini_get('asp_tags')) 
	die('<h3>Server Configuration Problem: asp_tags is enabled, but is not compatible with Savant.</h3>'
	. '<p>You can disable asp_tags in .htaccess, php.ini or generate your app with another template engine such as Smarty.</p>');

/**
 * INCLUDE PATH
 * Adjust the include path as necessary so PHP can locate required libraries
 */
set_include_path(
		GlobalConfig::$APP_ROOT . '/libs/' . PATH_SEPARATOR .
		GlobalConfig::$APP_ROOT . '/../phreeze/libs' . PATH_SEPARATOR .
		GlobalConfig::$APP_ROOT . '/vendor/phreeze/phreeze/libs/' . PATH_SEPARATOR .
		get_include_path()
);

/**
 * COMPOSER AUTOLOADER
 * Uncomment if Composer is being used to manage dependencies
 */
// $loader = require 'vendor/autoload.php';
// $loader->setUseIncludePath(true);

/**
 * SESSION CLASSES
 * Any classes that will be stored in the session can be added here
 * and will be pre-loaded on every page
 */
require_once "App/ExampleUser.php";

/**
 * RENDER ENGINE
 * You can use any template system that implements
 * IRenderEngine for the view layer.  Phreeze provides pre-built
 * implementations for Smarty, Savant and plain PHP.
 */
require_once 'verysimple/Phreeze/SavantRenderEngine.php';
GlobalConfig::$TEMPLATE_ENGINE = 'SavantRenderEngine';
GlobalConfig::$TEMPLATE_PATH = GlobalConfig::$APP_ROOT . '/templates/';

/**
 * ROUTE MAP
 * The route map connects URLs to Controller+Method and additionally maps the
 * wildcards to a named parameter so that they are accessible inside the
 * Controller without having to parse the URL for parameters such as IDs
 */
GlobalConfig::$ROUTE_MAP = array(

	// default controller when no route specified
	'GET:' => array('route' => 'Default.Home'),
		
	// example authentication routes
	'GET:loginform' => array('route' => 'SecureExample.LoginForm'),
	'POST:login' => array('route' => 'SecureExample.Login'),
	'GET:secureuser' => array('route' => 'SecureExample.UserPage'),
	'GET:secureadmin' => array('route' => 'SecureExample.AdminPage'),
	'GET:logout' => array('route' => 'SecureExample.Logout'),
		
	// Atendente
	'GET:atendentes' => array('route' => 'Atendente.ListView'),
	'GET:atendente/(:num)' => array('route' => 'Atendente.SingleView', 'params' => array('idatendente' => 1)),
	'GET:api/atendentes' => array('route' => 'Atendente.Query'),
	'POST:api/atendente' => array('route' => 'Atendente.Create'),
	'GET:api/atendente/(:num)' => array('route' => 'Atendente.Read', 'params' => array('idatendente' => 2)),
	'PUT:api/atendente/(:num)' => array('route' => 'Atendente.Update', 'params' => array('idatendente' => 2)),
	'DELETE:api/atendente/(:num)' => array('route' => 'Atendente.Delete', 'params' => array('idatendente' => 2)),
		
	// Doacao
	'GET:doacaos' => array('route' => 'Doacao.ListView'),
	'GET:doacao/(:num)' => array('route' => 'Doacao.SingleView', 'params' => array('iddoacao' => 1)),
	'GET:api/doacaos' => array('route' => 'Doacao.Query'),
	'POST:api/doacao' => array('route' => 'Doacao.Create'),
	'GET:api/doacao/(:num)' => array('route' => 'Doacao.Read', 'params' => array('iddoacao' => 2)),
	'PUT:api/doacao/(:num)' => array('route' => 'Doacao.Update', 'params' => array('iddoacao' => 2)),
	'DELETE:api/doacao/(:num)' => array('route' => 'Doacao.Delete', 'params' => array('iddoacao' => 2)),
		
	// Doador
	'GET:doadors' => array('route' => 'Doador.ListView'),
	'GET:doador/(:num)' => array('route' => 'Doador.SingleView', 'params' => array('iddoador' => 1)),
	'GET:api/doadors' => array('route' => 'Doador.Query'),
	'POST:api/doador' => array('route' => 'Doador.Create'),
	'GET:api/doador/(:num)' => array('route' => 'Doador.Read', 'params' => array('iddoador' => 2)),
	'PUT:api/doador/(:num)' => array('route' => 'Doador.Update', 'params' => array('iddoador' => 2)),
	'DELETE:api/doador/(:num)' => array('route' => 'Doador.Delete', 'params' => array('iddoador' => 2)),
		
	// Itemdoado
	'GET:itemdoados' => array('route' => 'Itemdoado.ListView'),
	'GET:itemdoado/(:num)' => array('route' => 'Itemdoado.SingleView', 'params' => array('iditemdoado' => 1)),
	'GET:api/itemdoados' => array('route' => 'Itemdoado.Query'),
	'POST:api/itemdoado' => array('route' => 'Itemdoado.Create'),
	'GET:api/itemdoado/(:num)' => array('route' => 'Itemdoado.Read', 'params' => array('iditemdoado' => 2)),
	'PUT:api/itemdoado/(:num)' => array('route' => 'Itemdoado.Update', 'params' => array('iditemdoado' => 2)),
	'DELETE:api/itemdoado/(:num)' => array('route' => 'Itemdoado.Delete', 'params' => array('iditemdoado' => 2)),
		
	// Motorista
	'GET:motoristas' => array('route' => 'Motorista.ListView'),
	'GET:motorista/(:num)' => array('route' => 'Motorista.SingleView', 'params' => array('idmotorista' => 1)),
	'GET:api/motoristas' => array('route' => 'Motorista.Query'),
	'POST:api/motorista' => array('route' => 'Motorista.Create'),
	'GET:api/motorista/(:num)' => array('route' => 'Motorista.Read', 'params' => array('idmotorista' => 2)),
	'PUT:api/motorista/(:num)' => array('route' => 'Motorista.Update', 'params' => array('idmotorista' => 2)),
	'DELETE:api/motorista/(:num)' => array('route' => 'Motorista.Delete', 'params' => array('idmotorista' => 2)),
		
	// Produto
	'GET:produtos' => array('route' => 'Produto.ListView'),
	'GET:produto/(:num)' => array('route' => 'Produto.SingleView', 'params' => array('idproduto' => 1)),
	'GET:api/produtos' => array('route' => 'Produto.Query'),
	'POST:api/produto' => array('route' => 'Produto.Create'),
	'GET:api/produto/(:num)' => array('route' => 'Produto.Read', 'params' => array('idproduto' => 2)),
	'PUT:api/produto/(:num)' => array('route' => 'Produto.Update', 'params' => array('idproduto' => 2)),
	'DELETE:api/produto/(:num)' => array('route' => 'Produto.Delete', 'params' => array('idproduto' => 2)),
		
	// Veiculo
	'GET:veiculos' => array('route' => 'Veiculo.ListView'),
	'GET:veiculo/(:num)' => array('route' => 'Veiculo.SingleView', 'params' => array('idveiculo' => 1)),
	'GET:api/veiculos' => array('route' => 'Veiculo.Query'),
	'POST:api/veiculo' => array('route' => 'Veiculo.Create'),
	'GET:api/veiculo/(:num)' => array('route' => 'Veiculo.Read', 'params' => array('idveiculo' => 2)),
	'PUT:api/veiculo/(:num)' => array('route' => 'Veiculo.Update', 'params' => array('idveiculo' => 2)),
	'DELETE:api/veiculo/(:num)' => array('route' => 'Veiculo.Delete', 'params' => array('idveiculo' => 2)),
		
	// Viagem
	'GET:viagems' => array('route' => 'Viagem.ListView'),
	'GET:viagem/(:num)' => array('route' => 'Viagem.SingleView', 'params' => array('idviagem' => 1)),
	'GET:api/viagems' => array('route' => 'Viagem.Query'),
	'POST:api/viagem' => array('route' => 'Viagem.Create'),
	'GET:api/viagem/(:num)' => array('route' => 'Viagem.Read', 'params' => array('idviagem' => 2)),
	'PUT:api/viagem/(:num)' => array('route' => 'Viagem.Update', 'params' => array('idviagem' => 2)),
	'DELETE:api/viagem/(:num)' => array('route' => 'Viagem.Delete', 'params' => array('idviagem' => 2)),

	// catch any broken API urls
	'GET:api/(:any)' => array('route' => 'Default.ErrorApi404'),
	'PUT:api/(:any)' => array('route' => 'Default.ErrorApi404'),
	'POST:api/(:any)' => array('route' => 'Default.ErrorApi404'),
	'DELETE:api/(:any)' => array('route' => 'Default.ErrorApi404')
);

/**
 * FETCHING STRATEGY
 * You may uncomment any of the lines below to specify always eager fetching.
 * Alternatively, you can copy/paste to a specific page for one-time eager fetching
 * If you paste into a controller method, replace $G_PHREEZER with $this->Phreezer
 */
// $GlobalConfig->GetInstance()->GetPhreezer()->SetLoadType("Doacao","FK_Doacao_Atendente",KM_LOAD_EAGER); // KM_LOAD_INNER | KM_LOAD_EAGER | KM_LOAD_LAZY
// $GlobalConfig->GetInstance()->GetPhreezer()->SetLoadType("Doacao","FK_Doacao_Doador",KM_LOAD_EAGER); // KM_LOAD_INNER | KM_LOAD_EAGER | KM_LOAD_LAZY
// $GlobalConfig->GetInstance()->GetPhreezer()->SetLoadType("Itemdoado","FK_ItemDoado_Doacao",KM_LOAD_EAGER); // KM_LOAD_INNER | KM_LOAD_EAGER | KM_LOAD_LAZY
// $GlobalConfig->GetInstance()->GetPhreezer()->SetLoadType("Itemdoado","FK_ItemDoado_Produto",KM_LOAD_EAGER); // KM_LOAD_INNER | KM_LOAD_EAGER | KM_LOAD_LAZY
// $GlobalConfig->GetInstance()->GetPhreezer()->SetLoadType("Viagem","FK_Viagem_Motorista",KM_LOAD_EAGER); // KM_LOAD_INNER | KM_LOAD_EAGER | KM_LOAD_LAZY
// $GlobalConfig->GetInstance()->GetPhreezer()->SetLoadType("Viagem","FK_Viagem_Veiculo",KM_LOAD_EAGER); // KM_LOAD_INNER | KM_LOAD_EAGER | KM_LOAD_LAZY
?>