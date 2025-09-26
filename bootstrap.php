<?php
date_default_timezone_set('America/Sao_Paulo');
require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;

$capsule->addConnection([
  'driver' => 'mysql',
  'host' => 'localhost',
  'database' => 'desafio',
  'username' => 'root',
  'password' => 'muitosegura'
]);

$capsule->bootEloquent();
