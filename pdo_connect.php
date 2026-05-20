<?php
$host = "localhost";
$dbname = "school";
$username = "root";
$password = "root";
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";  //dsn整合

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];
try{
    $pdo = new PDO($dsn, $username, $password, $options);

}catch (PDOException $e){
    die ("数据库链接失败".$e->getMessage());
}
