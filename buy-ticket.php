<?php
require_once __DIR__.'/includes/bootstrap.php';
require_once __DIR__.'/includes/crypto.php';
require_once __DIR__.'/includes/file-tools.php';
require_once __DIR__.'/includes/checkout.php';
if(!$user) $_SESSION['next']=$id;
requireUser();
$show=performance($id);
if(!$user['datelindja']) go('birth-date.php?id='.$id);
if(!oldEnough($user['datelindja'],$show)){
    go('show-details.php?id='.$show['pjesa_id'],tr('Për këtë shfaqje duhet të kesh mbushur ').$show['mosha_min'].tr(' vjeç në datën e shfaqjes.'));
}
if($post){
    $seats=selectedSeats($_POST['seats']??[]);
    $price=takeOrder(field('order'),$show);
    if(!$seats){
        $error=tr('Zgjidh nga 1 deri në 10 bileta.');
    }elseif($price===null){
        $error=tr('Formulari ka skaduar. Kontrollo biletat para se të provosh përsëri.');
    }else{
        $out=reserveSeats($user['id'],$id,$seats,$price);
        if($out['result']==='ok'){
            $saved=appendRecord('receipts/'.(getenv('THEATRE_DB')==='skena_qa_61217'?'qa-':'').$out['booking'].'.txt',[$out['booking'],$id,count($seats),$out['total'],date('c'),array_map('seatLabel',$seats)]);
            $message=field('method')==='demo'
                ? tr('Rezervimi u konfirmua. Pagesa u simulua pa tërhequr para.')
                : tr('Rezervimi u konfirmua.');
            go('my-tickets.php',$saved?$message:tr('Rezervimi u konfirmua, por dëftesa nuk u ruajt.'));
        }
        $error=match($out['result']){
            'ulese_zene'=>tr('Një nga ulëset sapo u rezervua. Zgjidh përsëri.'),
            'ulese_pavlefshme'=>tr('Kontrollo numrat e ulëseve.'),
            'cmimi_ndryshoi'=>tr('Çmimi ndryshoi. Kontrollo totalin e ri para konfirmimit.'),
            'nuk_ka_ulese'=>tr('Nuk ka vende të mjaftueshme.'),
            'shfaqja_ka_kaluar','shfaqja_nuk_ekziston'=>tr('Orari nuk është i disponueshëm.'),
            default=>tr('Rezervimi dështoi. Provo përsëri.')
        };
    }
    $show=performance($id);
}
$orderKey=startOrder($show);
$free=$show['ulset_e_lira'];
$busy=array_flip(array_column(rows('SELECT numri FROM uleset_rezervuara WHERE shfaqja_id=? AND aktive=1',[$id]),'numri'));
$map=array_chunk(range(1,$show['totali_ulseve']),10);
require __DIR__.'/includes/header.php';
require __DIR__.'/includes/seat-picker.php';
require __DIR__.'/includes/footer.php';
