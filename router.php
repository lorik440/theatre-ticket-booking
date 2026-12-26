<?php
if(PHP_SAPI!=='cli-server') exit;
$path=rawurldecode(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH));
if($path==='/' || preg_match('~^/(?:index\.html|(?:admin/)?[a-z0-9-]+\.php|(?:assets/(?:art|css|js)|uploads/posters)/[a-z0-9-]+\.(?:svg|css|js|png|jpg|jpeg))$~D',$path) && is_file(__DIR__.'/public'.$path)) return false;
http_response_code(404);
require __DIR__.'/public/404.php';
