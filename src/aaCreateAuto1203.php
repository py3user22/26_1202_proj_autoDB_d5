<?php 
session_start();
require_once 'ydbConnectTest1202.php';

// create global variables here
$auth = "<sup><i><u>Author:</u></i></sup>";
$logo1 = "J&ell;&delta;&bigcup;&delta;_G.";

if ( isset($_POST['make']) && isset($_POST['model']) && isset($_POST['year']) && isset($_POST['mileage']) ) {

    $sql = "INSERT INTO autos (make, model, year, mileage) VALUES (:make, :model, :year, :mileage)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(
        ':make' => $_POST['make'],
        ':model' => $_POST['model'],
        ':year' => $_POST['year'],
        ':mileage' => $_POST['mileage']
        )  
    );
    $_SESSION['success'] = 'Auto Record added ok!';
    header( 'Location: index1202.php' );
    return;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>26.1202 create new User and save to mysql</title>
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

    <a href="index1202.php">&rarr; index1202 </a> <br><br>

    <p class="par3"></p>
    <p class="par2"></p><br><br>

    <h2><i><b>Add A New Automobile Data </b></i> </h2>

        <form method="post">  
            <p> 
                Make:&emsp;&emsp;<input type="text" name="make"> <br><br>
                Model:&emsp;&emsp;<input type="text" name="model"> <br><br>
                Year:&emsp;<input type="text" name="year" id="year"><br><br>
                Mileage:&emsp;<input type="text" name="mileage">
                
            </p>
            <input type="submit" class="but1" value="Add New">
            <a href="bRead1202.php">Cancel</a>

        </form>    


    <br><br><br><br>
    <p class="par2"></p>
    <p class="par3"></p>
    <p class="par4">    <?= $auth; echo $logo1; ?>    </p>
    <a href="#topg" id="botpg" class="span1"><sup>&rarr; Link to page top</a></sup> <br><br>

</body>
</html>