<?php
require_once __DIR__.'/../app/config/config.php';
require_once __DIR__.'/../app/config/database.php';
require_once __DIR__.'/../app/core/Router.php';
require_once __DIR__.'/../app/controllers/AuthController.php';
require_once __DIR__.'/../app/controllers/DashboardController.php';
require_once __DIR__.'/../app/controllers/SettingsController.php';
require_once __DIR__.'/../app/controllers/LeadsController.php';
require_once __DIR__.'/../app/controllers/AdminController.php';
require_once __DIR__.'/../app/services/ActivityLog.php';
$router=new Router();
$router->add('GET','','AuthController@index');
$router->add('GET','login','AuthController@index'); $router->add('POST','login','AuthController@index');
$router->add('GET','register','AuthController@register'); $router->add('POST','register','AuthController@register');
$router->add('GET','logout','AuthController@logout');
$router->add('GET','dashboard','DashboardController@index');
$router->add('GET','settings','SettingsController@index'); $router->add('POST','settings/save','SettingsController@save');
$router->add('GET','leads','LeadsController@index');
$router->add('GET','admin','AdminController@index');
$router->add('GET','admin/users','AdminController@users');
$router->add('GET','admin/editUser','AdminController@editUser'); $router->add('POST','admin/editUser','AdminController@editUser');
$router->add('GET','admin/subscriptions','AdminController@subscriptions');
$router->add('GET','admin/activities','AdminController@activities');
$router->add('GET','admin/settings','AdminController@globalSettings'); $router->add('POST','admin/settings','AdminController@globalSettings');
if(isset($_GET['_routes'])){header('Content-Type:text/plain');$t=[['GET',''],['GET','login'],['GET','register'],['GET','logout'],['GET','dashboard'],['GET','settings'],['GET','leads'],['GET','admin'],['GET','admin/users'],['GET','admin/editUser'],['POST','admin/editUser'],['GET','admin/subscriptions'],['GET','admin/activities'],['GET','admin/settings'],['POST','admin/settings']];$f=0;foreach($t as $x){$r=$router->resolve($x[0],$x[1]);if(!$r)$f++;printf("%-5s %-20s => %s\n",$x[0],($x[1]===''?'(root)':$x[1]),$r?$r[0]:'***404***');}echo "\nRESULT: ".($f===0?'ALL ROUTES RESOLVE (0 broken)':"$f BROKEN")."\n";exit;}
$method=$_SERVER['REQUEST_METHOD'];$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);$path=str_replace('/leadsabi/public','',$path);$path=trim($path,'/');$router->dispatch($method,$path);
