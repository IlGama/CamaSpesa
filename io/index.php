<?php

session_start();
error_reporting(E_ALL);
ini_set('display_error',1);

require_once 'functions.php';
//require_once 'connection.php';
require_once 'html/body.php';

$pag = getParam('pag');

//Verificare se "token_casa" presente. In base a quello rimandare a utente_singolo oppure utente_casa
//require_once 'function/accesso.php';
switch($pag){
    case "":
        require_once 'function/accesso.php';
        break;

    case "utente_casa":
        require_once 'function/utente_casa.php';
        break;
    
    case "utente":
        require_once 'function/utente.php';
        break;
}   

require_once 'html/footer.php';
?>