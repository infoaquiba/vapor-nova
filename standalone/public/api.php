<?php
declare(strict_types=1);
$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$secure,'httponly'=>true,'samesite'=>'Strict']);
session_start();
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
function respond(array $data, int $status=200): never { http_response_code($status); echo json_encode($data, JSON_UNESCAPED_SLASHES|JSON_INVALID_UTF8_SUBSTITUTE); exit; }
if (empty($_SESSION['authenticated'])) respond(['error'=>'Authentification requise.'],401);
if ($_SERVER['REQUEST_METHOD']!=='POST') respond(['error'=>'Méthode non autorisée.'],405);
$input=json_decode((string)file_get_contents('php://input'),true);
if(!is_array($input)) respond(['error'=>'Requête invalide.'],400);
$csrf=(string)($_SERVER['HTTP_X_CSRF_TOKEN']??'');
if(empty($_SESSION['csrf'])||!hash_equals((string)$_SESSION['csrf'],$csrf)) respond(['error'=>'Jeton de sécurité invalide.'],403);
$configFile='/etc/vapor-nova/config.php'; if(!is_file($configFile)) respond(['error'=>'Configuration serveur absente.'],503); $config=require $configFile;
$rpc=(string)($config['aria2_rpc_url']??'http://127.0.0.1:6800/jsonrpc'); $secret=(string)($config['aria2_rpc_secret']??'');
function aria2(string $method,array $params=[]):mixed { global $rpc,$secret; if(!function_exists('curl_init')) throw new RuntimeException('Extension PHP cURL absente.'); if($secret!=='') array_unshift($params,'token:'.$secret); $payload=json_encode(['jsonrpc'=>'2.0','id'=>'vapor-nova','method'=>'aria2.'.$method,'params'=>$params]); $ch=curl_init($rpc); curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$payload,CURLOPT_HTTPHEADER=>['Content-Type: application/json'],CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>3,CURLOPT_TIMEOUT=>10]); $raw=curl_exec($ch); $err=curl_error($ch); $code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch); if($raw===false) throw new RuntimeException('Connexion Aria2 impossible : '.$err); $data=json_decode($raw,true); if($code>=400||!is_array($data)) throw new RuntimeException('Réponse Aria2 invalide.'); if(isset($data['error'])) throw new RuntimeException((string)($data['error']['message']??'Erreur Aria2.')); return $data['result']??null; }
function item(array $x):array { $files=$x['files']??[]; $name=$x['bittorrent']['info']['name']??''; if($name==='') $name=$files[0]['path']??($x['gid']??'Téléchargement'); return ['gid'=>$x['gid']??'','name'=>basename((string)$name),'status'=>$x['status']??'unknown','total'=>(int)($x['totalLength']??0),'done'=>(int)($x['completedLength']??0),'speed'=>(int)($x['downloadSpeed']??0),'connections'=>(int)($x['connections']??0),'error'=>$x['errorMessage']??'']; }
try { $action=(string)($input['action']??'status'); if($action==='status'){ $keys=['gid','status','totalLength','completedLength','downloadSpeed','connections','files','bittorrent','errorMessage']; $active=aria2('tellActive',[$keys]); $waiting=aria2('tellWaiting',[0,100,$keys]); $stopped=aria2('tellStopped',[0,100,$keys]); $map=fn($v)=>array_map('item',is_array($v)?$v:[]); respond(['active'=>$map($active),'waiting'=>$map($waiting),'stopped'=>$map($stopped)]); }
if($action==='add'){ $url=trim((string)($input['url']??'')); if(strlen($url)>8192||!preg_match('~^(https?://|magnet:\\?)~i',$url)) respond(['error'=>'Seuls les liens HTTP, HTTPS et magnet sont acceptés.'],422); $gid=aria2('addUri',[[$url]]); respond(['success'=>true,'gid'=>$gid]); }
$gid=(string)($input['gid']??''); if(!preg_match('/^[a-fA-F0-9]{8,32}$/',$gid)) respond(['error'=>'Identifiant de transfert invalide.'],422);
if($action==='pause') $result=aria2('pause',[$gid]); elseif($action==='unpause') $result=aria2('unpause',[$gid]); elseif($action==='remove'){try{$result=aria2('remove',[$gid]);}catch(Throwable $e){$result=aria2('removeDownloadResult',[$gid]);}} else respond(['error'=>'Action inconnue.'],422); respond(['success'=>true,'result'=>$result]);
} catch(Throwable $e){respond(['error'=>$e->getMessage()],502);}