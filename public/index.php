<?php
declare(strict_types=1);

use App\Core\DB;
use App\Core\Router;

require __DIR__ . '/../vendor/autoload.php';

ini_set('display_errors', '1');
error_reporting(E_ALL);

session_start();

$config = require __DIR__ . '/../config/config.php';
DB::init($config);

$r = new Router();

// auth
$r->get('/',          'AuthController@loginForm');
$r->post('/login',    'AuthController@login');
$r->get('/register',  'AuthController@registerForm');
$r->post('/register', 'AuthController@register');
$r->get('/logout',    'AuthController@logout');

// contacts
$r->get('/contacts',          'ContactsController@index');
$r->post('/contacts/create',  'ContactsController@store');


$out = $r->dispatch();
if (is_string($out)) echo $out;
