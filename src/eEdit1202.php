<?php 
session_start();
require_once 'ydbConnectTest1202.php';

// create global variables here
$auth = "<sup><i><u>Author:</u></i></sup>";
$logo1 = "J&ell;&delta;&bigcup;&delta;_G.";

if ( isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['id']) ) {

    $sql = "UPDATE users SET name = :name, email = :email, password = :password WHERE id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(
        ':name' => $_POST['name'],
        ':email' => $_POST['email'],
        ':password' => $_POST['password'],
        'user_id' => $_POST['id'] )  
    );
    $_SESSION['success'] = 'Record added ok!';
    header( 'Location: index1202.php' );
    return;
}


$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id ");
$stmt->execute(array(":id" => $_GET['id']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ( $row === false ) {
    $_SESSION['error'] = 'id value is incorrect';
    header('Location: index1202.php');
    return;
}



?>