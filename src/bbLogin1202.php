<?php 

require_once 'ydbConnectTest1202.php';
$auth = "<sup><i><u>Author:</u></i></sup>";
$logo1 = "J&ell;&delta;&bigcup;&delta;_G.";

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
            padding: 30px 15px 10px 10px;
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

        <form method="post">  
            <p>  
                UserName:&emsp;<input type="text" name="name" value=""> <br><br>
                Password:&emsp;<input type="password" name="password" value="">
            </p>
            <button type="submit" class="but1">Log In</button>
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