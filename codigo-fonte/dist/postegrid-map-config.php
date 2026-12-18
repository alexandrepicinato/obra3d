<?php
declare(strict_types=1);
header('Content-Type: text/javascript; charset=utf-8');header('Cache-Control: no-store');header('X-Content-Type-Options: nosniff');
$local=dirname(__DIR__).'/mapa/config.js';
if(is_file($local)){readfile($local);echo "\nwindow.OBRACAMADA_POSTEGRID_PROXY='../mapa/pmtiles-proxy.php';window.OBRACAMADA_POSTEGRID_BASE='../mapa/';window.OBRACAMADA_POSTEGRID_LOCAL=true;";exit;}
$context=stream_context_create(['http'=>['timeout'=>20,'ignore_errors'=>true,'follow_location'=>0]]);$data=@file_get_contents('https://postegrid.com.br/mapa/config.js',false,$context,0,131073);
if($data===false||strlen($data)>131072||strpos($data,'FOTO_OCR_MAP_CONFIG')===false){http_response_code(502);echo "throw new Error('Não foi possível ler a configuração publicada do PosteGrid.');";exit;}
echo $data;echo "\nwindow.OBRACAMADA_POSTEGRID_PROXY='./postegrid-map-proxy.php';window.OBRACAMADA_POSTEGRID_BASE='https://postegrid.com.br/mapa/';window.OBRACAMADA_POSTEGRID_LOCAL=false;";
