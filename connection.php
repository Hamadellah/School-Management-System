<?php
try {    
    $conn = new PDO("mysql:host:localhost;dbname=school_db","root","123456");
} catch (\Throwable $th) {
    echo $th->getMessage();
}
hh