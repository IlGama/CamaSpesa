<?php

return [
    'mysql_host' => 'localhost',
    'mysql_user' => 'root',
    'mysql_password' => '',
    'mysql_db' => 'corsophp',
    'pag' => 1,
    'fn' => "",
    'recordsPerPage'=> 10,
    'maxLinks' => 10,
    'recordsPerPageOption'=> [5,10,15,20,50,100],
    'orderByColumns' => ['id', 'username', 'email', 'fiscalcode', 'age'],
    'uploadDir' => 'avatar',
    'maxFileSize' => 2*1024*1024,
    'mimeTypes' => ['image/jpeg','image/png','image/gif']
];