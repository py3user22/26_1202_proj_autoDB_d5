<?php 

require_once 'ydbConnectTest1202.php';
session_start();

$auth = "<sup><i><u>Author:</u></i></sup>";
$logo1 = "J&ell;&delta;&bigcup;&delta;_G.";

if ( isset($_POST['delete']) && isset($_POST['id']) ) {

    $sql = "DELETE FROM users WHERE user_id = :zip";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(':zip' => $_POST['id']));

    $_SESSION['success'] = 'Record deleted';
    header( 'Location: index1202.php' );
    return;

}

if ( ! isset($_GET['user_id']) ) {
    
    $_SESSION['error'] = "Missing user id";
    header('Location: index1202.php');
    return;
}

$stmt = $pdo->prepare("SELECT name, user_id FROM users WHERE user_id = :xyz");
$stmt->execute(array(":xyz" => $_GET['id']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ( $row === false ) {

    $_SESSION['error'] = 'Bad value for user id';
    header('Location: index1202.php');
    return;
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>26.1202 delete and save to mysql</title>
    <style>

        .par2 {    border: 2px solid green; width: 25%; margin: 2px;  }
        .par3 {    border: 3px solid darkgreen; width: 35%; margin: 2px;  }

        .par4 {    color: darkblue;    }
        .span1 {    color: orange;    }

    </style>    
</head>
<body>
    
    <br><br>

    <a href="#botpg" id="topg" class="span1"><sup>&rarr; Link to page end</a></sup> <br><br>
    <a href="index1202.php">&rarr; index1202 </a> 
    <p class="par2"></p>
    <p class="par3"></p> <br><br>

    <p>
        Confirm: Deleting <?= htmlentities($row['name']) ?> 

        <form method="post"> 

            <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
            <input type="submit" value="Delete" name="delete">
            <a href="index1202.php">Cancel</a>

        </form>

    </p>

    <p class="par2"></p>
    <p class="par3"></p>
    <p class="par4">    <?= $auth; echo $logo1; ?>    </p>
    <a href="#topg" id="botpg" class="span1"><sup>&rarr; Link to page top</a></sup> <br><br>

</body>
</html>