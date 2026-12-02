<?php
session_start();
require_once 'ydbConnectTest1202.php';

// create global variables
$auth = "<sup><i><u>Author:</u></i></sup>";
$logo1 = "J&ell;&delta;&bigcup;&delta;_G.";


if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email === '' || $password === '') {
        $_SESSION['error'] = "Email and password are required";
        header("Location: login1202.php");
        return;
    }

    // Look up matching email and password directly in the users table
    $stmt = $pdo->prepare('SELECT id, username, email FROM users WHERE email = :em AND password = :pw');
    $stmt->execute(array(
        ':em' => $email,
        ':pw' => $password
    ));
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row !== false) {
        $_SESSION['name'] = $row['username'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['success'] = "Logged in.";
        header("Location: index1202.php");
        return;
    } else {
        $_SESSION['error'] = "Incorrect email or password";
        header("Location: login1202.php");
        return;
    }
}
// $na = htmlentities($row['name']);
// $em = htmlentities($row['email']);
// $pa = htmlentities($row['password']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>26.1202 read mysql tables </title>
    <style>

        .par2 {    border: 2px solid green; width: 25%; margin: 2px;  }
        .par3 {    border: 3px solid darkgreen; width: 35%; margin: 2px;  }
        .par4 {    color: darkblue;    }
        .span1 {    color: orange;    }
        .div1 {    
            border: 1px solid darkblue;
            padding: 2px 5px 2px 5px;
            width: fit-content;
        }

    </style>    
</head>
<body>
    
    <br><br>

    <a href="#botpg" id="topg" class="span1"><sup>&rarr; Link to page end</a></sup> <br><br>

    <a href="index1202.php">&rarr; index1202 </a> <br><br>

   
    <p>Use this page as Welcome page to link to Login page </p>
    <p class="par2"></p>
    <p class="par3"></p>
    <br><br><br><br>
    
    <h2><b>Please Log In</b></h2>
    <div class="div1"> 
        <?php
            if (isset($_SESSION['error'])) {
            echo '<p style="color:red">' . htmlentities($_SESSION['error']) . "</p>\n";
            unset($_SESSION['error']);
            }
        ?>
        <form method="post">  
            <p>  
                Email:&emsp;&emsp;<input type="text" name="email"> <br><br>
                Password:&emsp;<input type="password" name="password" id="password">
            </p>
            <input type="submit" class="but1" value="Log In">
            <a href="bRead1202.php">Cancel</a>

        </form>
    
    </div>

    <br><br><br><br>
    <p class="par2"></p>
    <p class="par3"></p>
    <p class="par4">    <?= $auth; echo $logo1; ?>    </p>
    <a href="#topg" id="botpg" class="span1"><sup>&rarr; Link to page top</a></sup> <br><br>
 
</body>
</html>