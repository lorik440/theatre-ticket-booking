<?php
function performance($id){
    $show=sql('SELECT s.*,p.titulli,p.mosha_min,p.kohezgjatja_min FROM programi_me_oferta s JOIN pjeset p ON p.id=s.pjesa_id WHERE s.id=? AND data_ora>NOW()',[$id])->fetch();
    if(!$show) stopPage(404);
    return $show;
}

// Çdo formular ka çmimin e vet. Mbaj vetëm 10 formularët e fundit.
function startOrder($show){
    $key=bin2hex(random_bytes(16));
    $_SESSION['orders'][$key]=[
        'id'=>(int)$show['id'],
        'price'=>$show['cmimi'],
        'capacity'=>$show['totali_ulseve'],
        'time'=>$show['data_ora'],
        'play'=>$show['pjesa_id'],
        'hall'=>$show['salla']
    ];
    $_SESSION['orders']=array_slice($_SESSION['orders'],-10,null,true);
    return $key;
}

function takeOrder($key,$show){
    $order=$_SESSION['orders'][$key]??null;
    unset($_SESSION['orders'][$key]);
    if(!$order || $order['id']!==(int)$show['id'] ||
       $order['capacity']!==$show['totali_ulseve'] || $order['time']!==$show['data_ora'] ||
       $order['play']!==$show['pjesa_id'] || $order['hall']!==$show['salla']) return null;
    return $order['price'];
}

function selectedSeats($input){
    if(!is_array($input) || !$input || count($input)>10) return [];
    $seats=array_map(fn($n)=>number($n,65535),array_values($input));
    if(in_array(0,$seats,true) || count(array_unique($seats))!==count($seats)) return [];
    return $seats;
}

function reserveSeats($userId,$showId,$seats,$price){
    $code=encryptCode(strtoupper(bin2hex(random_bytes(8))));
    sql('CALL sp_rezervo_uleset(?,?,?,?,?,@status,@total,@booking)',
        [$userId,$showId,json_encode($seats),$price,$code])->closeCursor();
    return sql('SELECT @status AS result,@total AS total,@booking AS booking')->fetch();
}
