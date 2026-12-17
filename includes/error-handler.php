<?php
ini_set('display_errors','0');
set_exception_handler(function(Throwable $ex){
    error_log((string)$ex);
    http_response_code(500);
    echo '<meta charset="utf-8">'.(($_COOKIE['skena_lang']??'')==='en'?'Unable to process your request. Please try again.':'Nuk mund ta përpunojmë kërkesën. Kontrollo lidhjen me teatrin dhe provo përsëri.');
});
set_error_handler(function($level,$message,$file,$line){
    error_log("$file:$line $message");
    return true;
});
