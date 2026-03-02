<?php
//require 'connection.php';
//Funzioni Helper per aiutarci a riempire autonomamente il database di prova
function getConfig($params, $default = null){
    $config = require 'config.php';
    //return array_key_exists($params, $config)? $config[$params] : null;
    return $config[$params] ?? $default;
}

function getParam($param, $default=''){
    return $_REQUEST[$param] ?? $default;
}
function getRandName()
{
    $names = [
        'Mario', 'Luigi', 'Pippo', 'Pluto', 'Paperino'
    ];

    $lastNames = [
        'Rossi', 'Verdi', 'Bianchi', 'Neri', 'Gialli'
    ];

    $rand1 = mt_rand(0, count($names) -1);
    $rand2 = mt_rand(0, count($lastNames) -1);
    //Prendo un nome casuale
    $person = $names[$rand1].' '.$lastNames[$rand2];

    return strtolower($person);
}
//echo getRandName();

function getRandEmail($name)
{
    $domains = [
        'gmail.com', 'yahoo.com', 'hotmail.com', 'libero.it', 'outlook.com'
    ];

    $rand1 = mt_rand(0, count($domains)-1);
            
    $str =  //Raccogliamo il name generato e rimpiazziamo gli spazi con i punti
            str_replace(' ', '.', $name).
            //Concatenamo un numero casuale per rendere l'email unica
            mt_rand(10,99).
            //chiocciola
            '@'.
            //Aggiungiamo un dominio casuale
            $domains[$rand1];

    return $str;
}
//echo getRandEmail(getRandName());

function getRandFiscalCode(){

    $i = 16;
    $res = '';

    //chr restituisce il carattere corrispondente al valore ASCII passato come parametro
    while ($i > 0){
        
        $res .= chr(mt_rand(65,90)); //A-Z in ASCII -> Ascii(Random 65-90)
        $i--;

    }
    return $res;
}
//echo getRandFiscalCode();

function getRandomAge(){
    return mt_rand(18, 99);
}
//echo getRandomAge();

function insertRandUser($totale, mysqli $conn){
    
    while($totale > 0){
        //username, email, fiscalcode, age
        $username= getRandName();
        $email = getRandEmail($username);
        $fiscalcode = getRandFiscalCode();
        $age = getRandomAge();

        $sql = 'INSERT INTO users (username, email, fiscalcode,age) VALUES ';
        $sql .="('$username', '$email', '$fiscalcode', $age)";
        echo $totale . ' : '. $sql.'<br>';

        $res = $conn -> query($sql);
        if(!$res){
            echo $conn -> errno.' '.$conn->error.'<br>';
        } else {
            $totale--;
        }
    }
}
//insertRandUser(600, $mysqli);

function getUsers( array $params = []){

    /**
     * 
     */
    $conn = $GLOBALS['mysqli'];
    $records = [];
    
    //Raccolgo il valore altrimenti setto automaticamente a 10
    $limit = $params['recordsPerPage'] ?? 10;
    
    //Raccolgo il valore altrimenti setto automaticamente a id
    $orderBy = $params['orderBy'] ?? 'id';
    
    //Raccolgo il valore altrimenti setto automaticamente a ASC
    $orderDir = $params['orderDir'] ?? 'ASC';
    if($orderDir !== 'ASC' && $orderDir !== 'DESC'){
        $orderDir = 'ASC';
    }
    
    //Raccolgo il valore search altrimenti setto automaticamante a vuoto
    $search = $params['search'] ??'';

    //Raccolgo il valore di page altrimenti setto automaticamante a 
    $page = $params['page'] ?? 1;
    $start = $limit * ($page -1);

    //chiamata al DB
    $sql = 'SELECT * FROM users';
    if($search){
        $sql .= ' WHERE';
        if(is_numeric($search)){
            $sql .= " (id = $search OR age = $search)";
        } else {
            $sql .= " (fiscalcode like '%$search%' OR email like '%$search%' OR username like '%$search%')";
        }
    }
    $sql .= " ORDER BY $orderBy $orderDir LIMIT $start,$limit";
    
    //echo '<br>'.$sql;

    $res = $conn -> query($sql);
    if($res){
        while ($row = $res->fetch_assoc()){
            $records[] = $row;
        }
    }
    return $records;
}

function getTotalUserCount( string $search = ''){

    $conn = $GLOBALS['mysqli'];

    //chiamata al DB
    $sql = 'SELECT COUNT(*) AS totale FROM users';
    if($search){
        $sql .= ' WHERE';
        if(is_numeric($search)){
            $sql .= " id = $search OR age = $search";
        } else {
            $search = $conn->real_escape_string($search);
            $sql .= " fiscalcode like '%$search%' OR email like '%$search%' OR username like '%$search%'";
        }
    }
    
    //echo $sql;

    $res = $conn -> query($sql);
    if($res){
        while ($res && $row = $res->fetch_assoc()){
            return (int) $row['totale'];
        }
    }
    return 0;
}

function showSessionMessage(){
    if(!empty($_SESSION['message'])){
        $message = $_SESSION['message'];;
        unset($_SESSION['message']);
        $alertType = $_SESSION['messageType'];
        unset($_SESSION['messageType']);
        require_once "views/message.php";
    }
}

function redirectWithParams(): void{
    $params = $_GET;
    if(isset($params['id']))
        unset($params['id']);
    if(isset($params['action']))
        unset($params['action']);
    $queryString = http_build_query($params);
    header('Location:../index.php'.$queryString);
    exit;
}
/** 
 *
 * MANCA GESTIONE DIMENSIONE FILE E UN PO' TUTTO SUI FILE_PHOTO
 *  
 */
function validateUserData($data){
    $errors = [];
        if(empty($data['username']) || strlen($data['username']) > 64){
            $data['username'] = 'Non Valido, deve esere più corto';
        }
        if(!filter_var($data['email'], FILTER_VALIDATE_EMAIL)){
            $data['email'] = 'Email non valida';
        }
        if(empty($data['fiscalcode']) || strlen($data['fiscalcode']) !== 16) {
            $data['fiscalcode'] = 'Formato non accettato. Controlla che ci siano 16 caratteri';
        }
        if(($data['age'] < 18) || ($data['age']) > 150){
            $data['age'] = 'O sei troppo piccolo o sei morto';
        }
    return $errors;
}
function dd(...$data){
    var_dump($data);
    die;
}
//var_dump();
