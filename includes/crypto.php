<?php
function ticketKey(){
    $file=__DIR__.'/../config/key.bin';
    if(!is_file($file) && ($handle=fopen($file,'xb'))){
        fwrite($handle,random_bytes(32));
        fclose($handle);
    }
    $key=file_get_contents($file);
    if(strlen($key)!==32) throw new RuntimeException('Çelësi mungon.');
    return $key;
}
function encryptCode($code){
    $iv=random_bytes(12);
    $data=openssl_encrypt($code,'aes-256-gcm',ticketKey(),OPENSSL_RAW_DATA,$iv,$tag);
    if($data===false) throw new RuntimeException('Enkriptimi dështoi.');
    return base64_encode($iv.$tag.$data);
}
function decryptCode($code){
    $data=base64_decode($code,true);
    if(strlen($data)<29) return tr('Kodi nuk lexohet');
    return openssl_decrypt(substr($data,28),'aes-256-gcm',ticketKey(),OPENSSL_RAW_DATA,substr($data,0,12),substr($data,12,16))?:tr('Kodi nuk lexohet');
}
