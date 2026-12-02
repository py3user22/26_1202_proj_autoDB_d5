<?php 

require_once 'ydbConnectTest1202.php';
$auth = "<sup><i><u>Author:</u></i></sup>";
$logo1 = "J&ell;&delta;&bigcup;&delta;_G.";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>

        .par2 {    border: 2px solid green; width: 25%; margin: 2px;  }
        .par3 {    border: 3px solid darkgreen; width: 35%; margin: 2px;  }
        .par4 {    color: darkblue;    }
        .span1 {    color: orange;    }
    </style>
    <title>26.1202 index1202 homepage</title>
</head>
<body>
    <br><br>

    <a href="#botpg" id="topg" class="span1"><sup>&rarr; Link to page end</a></sup> <br><br>

    <a href="aCreate1202.php" id="topg">&rarr; aCreate1202 </a> <br><br>

    <a href="bRead1202.php">&rarr; bRead1202 </a> <br><br>
    
    <a href="cUpdate1202.php">&rarr; cUpdate1202 </a> <br><br>
    
    <a href="dDelete1202.php">&rarr; dDelete1202 </a> <br><br>
    
    
    <div class="div1"></div>

    <div class="div2"></div>

    <div class="div3"></div>

    <div class="div4"></div>

    <p class="par1"></p>




    <p class="par2"></p>
    <p class="par3"></p>
    <br><br><br><br>
    <p class="par4">    <?= $auth; echo $logo1; ?>    </p>

    <a href="#topg" id="botpg" class="span1"><sup>&rarr; Link to page top</a></sup> <br><br>
    
</body>
</html>