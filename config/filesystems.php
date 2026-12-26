<?php
return ['default'=>env('FILESYSTEM_DISK','local'),'disks'=>[
 'local'=>['driver'=>'local','root'=>storage_path('app/private'),'serve'=>true,'throw'=>false,'report'=>false],
 'public'=>['driver'=>'local','root'=>storage_path('app/public'),'url'=>env('APP_URL').'/storage','visibility'=>'public','throw'=>false,'report'=>false],
 'media'=>['driver'=>'local','root'=>storage_path('app/public/media'),'url'=>rtrim(parse_url(env('APP_URL', ''), PHP_URL_PATH) ?: '', '/').'/storage/media','visibility'=>'public','throw'=>true,'report'=>false],
 'media_private'=>['driver'=>'local','root'=>storage_path('app/private/media'),'throw'=>true,'report'=>false],
 ],'links'=>[public_path('storage')=>storage_path('app/public')]];
