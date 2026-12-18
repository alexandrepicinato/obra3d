<?php
declare(strict_types=1);
header('X-Content-Type-Options: nosniff');
if(!in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true)){http_response_code(405);exit;}
$offset=filter_var($_GET['offset']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);$length=filter_var($_GET['length']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>4194304]]);
if($offset===false||$offset===null||$length===false||$length===null){http_response_code(400);exit('Intervalo PMTiles inválido.');}
$target='https://postegrid.com.br/mapa/pmtiles-proxy.php?offset='.$offset.'&length='.$length;
$context=stream_context_create(['http'=>['timeout'=>25,'ignore_errors'=>true,'follow_location'=>0,'header'=>"Accept: application/vnd.pmtiles\r\n"]]);$data=@file_get_contents($target,false,$context,0,$length+1);$code=0;
foreach($http_response_header??[] as $line)if(preg_match('/^HTTP\/\S+\s+(\d+)/',$line,$m))$code=(int)$m[1];
if($code!==206||$data===false||strlen($data)<1||strlen($data)>$length){http_response_code($code===503?503:502);header('Content-Type: text/plain; charset=utf-8');header('Cache-Control: no-store');exit('O mapa hospedado no PosteGrid está indisponível (HTTP '.$code.'). Tente novamente quando o servidor estiver disponível.');}
http_response_code(206);header('Content-Type: application/octet-stream');header('Cache-Control: private, max-age=300');foreach($http_response_header??[] as $line)if(preg_match('/^(Content-Range|ETag|Last-Modified|Accept-Ranges):/i',$line))header($line);header('Content-Length: '.strlen($data));if(($_SERVER['REQUEST_METHOD']??'GET')!=='HEAD')echo $data;
