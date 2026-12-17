<?php
$p=$_GET['page']?? '';
switch($p){
    case'inventaris' :
        require_once 'inventaris.php';
        break; 
        case 'kunci' :
            require_once 'kunci.php';
            break; 
        case 'piket':
            require_once 'piket.php';
            break; 
        case 'ganti_sandi':
            require_once 'ganti_sandi.php';
            break;
    default :
        require_once 'beranda.php';
        break;
}
?>