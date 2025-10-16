<?php
declare(strict_types=1);
require __DIR__ . '/../config/confing.php';
spl_autoload_register(function ($class) {
  foreach([__DIR__.'/../core/',__DIR__ . '/../app/controllers',__DIR__ . '/../app/models'] as $b) {
    $file = $b . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
      require $f;
      return;
    }
  }
});
if(!is_dir(UPLOAD_DIR)){
  mkdir(UPLOAD_DIR,0755,true);
}

$basePath = rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']??'/')),'/');
$router = new Router($basePath);

$router->get('/',[MensajeController::class,'index']);
$router->get('/mensajes',[MensajeController::class,'index']);
$router->get('/mensajes/create',[MensajeController::class,'create']);
$router->get('/mensajes/store',[MensajeController::class,'store']);
$router->get('/mensajes/edit',[MensajeController::class,'edit']);
$router->get('/mensajes/update',[MensajeController::class,'update']);
$router->get('/mensajes/delete',[MensajeController::class,'delete']);
$router->dispatch();
