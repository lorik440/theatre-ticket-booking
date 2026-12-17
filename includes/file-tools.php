<?php
function appendRecord($path,$data){
    return file_put_contents(__DIR__.'/../data/'.$path,json_encode($data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR).PHP_EOL,FILE_APPEND|LOCK_EX)!==false;
}
function uploadPoster($file){
    if($file['error']===UPLOAD_ERR_NO_FILE) return null;
    if($file['error']!==UPLOAD_ERR_OK || $file['size']>2097152) return false;
    $tmp=$file['tmp_name'];
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $ext=['image/jpeg'=>'jpg','image/png'=>'png'][$mime]??null;
    if(!$ext || !in_array(strtolower(pathinfo($file['name'],PATHINFO_EXTENSION)),$ext==='jpg'?['jpg','jpeg']:['png'],true) || !getimagesize($tmp)) return false;
    $name=bin2hex(random_bytes(16)).'.'.$ext;
    return move_uploaded_file($tmp,__DIR__.'/../uploads/posters/'.$name)?$name:false;
}
