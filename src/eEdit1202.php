<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'ydbConnectTest1202.php';


// Make sure PDO throws exceptions if SQL fails
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


// create global variables here
$auth = "<sup><i><u>Author:</u></i></sup>";
$logo1 = "J&ell;&delta;&bigcup;&delta;_G.";


// // test variables being sent --temp code
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     var_dump($_POST);
//     exit;
// }


if ($_SERVER[ 'REQUEST_METHOD' ]=== 'POST') {

    if ( 
        isset($_POST['name'], $_POST['email'], $_POST['password'],$_POST['user_id']) && $_POST['user_id'] !== '' ) {

        $sql = "UPDATE users SET username = :name, email = :email, password = :password WHERE id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name'     => $_POST['name'],
            ':email'    => $_POST['email'],
            ':password' => $_POST['password'],
            'user_id'   => $_POST['user_id'], ]
        );

        $_SESSION['success'] = 'Record edited ok!';
        header( 'Location: index1202.php' );
        exit;
    } else {

        $_SESSION['error'] = 'Missing form fields on submit';
        header( 'Location: index1202.php' );
        exit;      
    }
}

if (!isset($_GET['id']) || $_GET['id'] === '') {

    $_SESSION['error'] = 'Missing id value';
    header('Location: index1202.php');
    exit;
}



$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id ");
$stmt->execute(array(":id" => $_GET['id']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ( $row === false ) {
    $_SESSION['error'] = 'id value is incorrect';
    header('Location: index1202.php');
    exit;
}

$nam = htmlentities($row['name'] ?? '', ENT_QUOTES, 'UTF-8' );
$emi = htmlentities($row['email'] ?? '', ENT_QUOTES, 'UTF-8' );
$pas = htmlentities($row['password'] ?? '', ENT_QUOTES, 'UTF-8' );
$user_id = htmlentities((string)($row['id'] ?? ''), ENT_QUOTES, 'UTF-8');

?>

<div> 

    <p class="">Edit User </p>

        <form method="post" action="eEdit1202.php?id=<?= $user_id ?>">

            Name: <input type="text" name="name" value="<?= $nam ?>">  <br><br>

            Email: <input type="text" name="email" value="<?= $emi ?>">  <br><br>

            Password: <input type="text" name="password" value="<?= $pas ?>">  <br><br>

            <input type="hidden" name="user_id" value="<?= $user_id ?>"> <br><br>

            <input type="submit" value="update">
            <a href="index1202.php">Cancel</a>

        </form>

</div>