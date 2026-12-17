<?php
function sql($query,$params=[]){
    global $pdo;
    $stmt=$pdo->prepare($query);
    $stmt->execute($params);
    return $stmt;
}
function rows($query,$params=[]){
    $stmt=sql($query,$params);
    $rows=$stmt->fetchAll();
    $stmt->closeCursor();
    return $rows;
}
function e($value){return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}
function go($path,$notice=''){
    $_SESSION['notice']=$notice;
    header('Location: '.BASE.$path,true,303);
    exit;
}
function stopPage($status){
    http_response_code($status);
    require __DIR__."/../$status.php";
    exit;
}
function monthName($time){
    return [tr('Janar'),tr('Shkurt'),tr('Mars'),tr('Prill'),tr('Maj'),tr('Qershor'),tr('Korrik'),tr('Gusht'),tr('Shtator'),tr('Tetor'),tr('Nëntor'),tr('Dhjetor')][date('n',$time)-1];
}
function when($date){
    $time=strtotime($date);
    return date('j ',$time).monthName($time).date(' Y · H:i',$time);
}
function poster($play){
    if($play['posteri']) return BASE.'uploads/posters/'.rawurlencode(basename($play['posteri']));
    $art=['Hamleti'=>'crown','Shkaba'=>'bird','Liqeni i Mjellmave'=>'swan','Rigoleto'=>'mask',
        'Matilda'=>'matilda','Mamma Mia!'=>'mamma','The Lion King'=>'lion','Wicked'=>'wicked','Les Misérables'=>'les','Kurthi i miut'=>'mouse','Dëshmitari i akuzës'=>'witness'];
    $key=$art[$play['titulli']]??null;
    $file=$key.(in_array($key,['bird','les'],true)?'.png':'.jpeg');
    if(!$key || !is_file(__DIR__.'/../assets/art/'.$file)){
        $file=in_array($key,['crown','bird','swan'],true)?$key.'.svg':'mask.svg';
    }
    return BASE.'assets/art/'.$file;
}
function seatLabel($n){
    $row=intdiv($n-1,10)+1;
    $name='';
    while($row>0){
        $row--;
        $name=chr(65+$row%26).$name;
        $row=intdiv($row,26);
    }
    return $name.(($n-1)%10+1);
}
function ageLabel($age){
    if($age===null) return tr('Mosha e papërcaktuar');
    return $age ? $age.'+' : tr('Të gjitha moshat');
}
function schedule($date,$minutes){
    $start=new DateTimeImmutable($date);
    $end=$start->modify('+'.(int)$minutes.' minutes');
    return when($date).'–'.($start->format('Ymd')===$end->format('Ymd')?$end->format('H:i'):when($end->format('Y-m-d H:i:s')));
}
function upcoming(){
    return rows('SELECT s.*,p.titulli,p.pershkrimi,p.zhanri,p.posteri,p.kohezgjatja_min,p.mosha_min,r.average,r.reviews
        FROM programi_me_oferta s JOIN pjeset p ON p.id=s.pjesa_id
        LEFT JOIN (SELECT pjesa_id,ROUND(AVG(yje),1) AS average,COUNT(*) AS reviews
                   FROM vleresimet WHERE publik=1 GROUP BY pjesa_id) r ON r.pjesa_id=p.id
        WHERE s.data_ora>NOW() ORDER BY s.data_ora');
}
function priceLabel($show){
    if(!$show['ulset_e_lira']) return tr('Shitur');
    $old=$show['zbritja']?'<del>'.e($show['cmimi_baze']).' €</del> ':'';
    return $old.e($show['cmimi']).' €';
}
