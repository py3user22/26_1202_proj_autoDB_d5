<?php 
session_start();
require_once 'ydbConnectTest1202.php';

// create global variables here
$auth = "<sup><i><u>Author:</u></i></sup>";
$logo1 = "J&ell;&delta;&bigcup;&delta;_G.";

if ( isset($_SESSION['error'])) {
    echo '<p style="color:red">' .$_SESSION['error']."</p>\n";
    unset($_SESSION['error']);
}

if ( isset($_SESSION['success'])) {
    echo '<p style="color:darkgreen">' .$_SESSION['success']."</p>\n";
    unset($_SESSION['success']);
}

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
        .span2 {    color: green;    }
        .div1 {    margin: 20px; border: 1px solid green; padding: 5px 15px 5px 5px; width: fit-content;   }

        .table {    background-color: bisque; border: 1px solid black; margin: 8px; border-radius: 0 15px 0 0; }
        .table th {    border: 1px solid black; color: blue; padding: 3px; border-radius: 0 15px 0 15px;   }
        .table td {    border: 1px solid blue; color: darkviolet; padding: 2px 3px 2px 3px; text-align: center;  }

        .div2 {    margin: 8px 15px 5px 10px; border: 1px solid darkgreen; padding: 5px;    }
        h2 {    margin: 10px 15px 2px 15px; }
    </style>
    <title>26.1202 index1202 homepage</title>
</head>
<body>
    <br><br>

    <a href="#botpg" id="topg" class="span1"><sup>&rarr; Link to page end</a></sup> <br><br>

    <a href="aCreate1202.php">&rarr; aCreate1202 </a> <br><br>

    <a href="aaCreateAuto1203.php">&rarr; aaCreateAuto1203 </a> <br><br>

    <a href="bRead1202.php">&rarr; bRead1202 </a> <br><br>
    
    <a href="cUpdate1202.php">&rarr; cUpdate1202 </a> <br><br>
    
    <a href="dDelete1202.php">&rarr; dDelete1202 </a> <br><br>
  
    <p class="par2"></p>
    <p class="par3"></p>   <br><br>
    <h2><b>Welcome to the Automobiles Database </b></h2>
    <div class="div2">

        <?php 
        
            echo('<table class="table">'."\n");

            // Add the column headers here (outside the loop)
            echo "<tr><th>ID</th><th>Email</th><th>Password</th><th>Action</th></tr>\n";

            $stmt = $pdo->query("SELECT email, password, id FROM users");
            
            while ( $row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr><td>";

                echo(($row['id'])); echo "</td><td>";
                echo(htmlentities($row['email'])); echo "</td><td>";
                echo(htmlentities($row['password'])); 
                
                echo "</td><td>";
                echo('<a href="eEdit1202.php?id='.$row['id'].'">Edit</a> / ' );
                echo('<a href="dDelete1202.php?id='.$row['id'].'">Delete</a>' );
                echo("</td></tr>\n");
            }        
        ?>
        </table>
        <br><br>
        <a href="aCreate1202.php" class="span2">Add New Entry</a><br><br>
        <a href="eLogout1202.php" class="span1">Logout</a>    

    </div>





    <br><br><br><br>
    <p class="par2"></p>
    <p class="par3"></p>   
    <h2><b>Welcome to the Automobiles Database </b></h2>
    <div class="div2">

        <?php 
        
            echo('<table border="1">'."\n");

            // Add the column headers here (outside the loop)
            echo "<tr><th>Make</th><th>Model</th><th>Year</th><th>Mileage</th><th>Action</th></tr>\n";

            $stmt = $pdo->query("SELECT make, model, year, mileage, autos_id FROM autos");
            while ( $row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr><td>";
                echo(htmlentities($row['make'])); echo "</td><td>";
                echo(htmlentities($row['model'])); echo "</td><td>";
                echo(htmlentities($row['year'])); echo "</td><td>";
                echo(htmlentities($row['mileage'])); echo "</td><td>";

                echo('<a href="edit1202.php?id='.$row['autos_id'].'">Edit</a> / ' );
                echo('<a href="delete1202.php?id='.$row['autos_id'].'">Delete</a>' );

                echo("</td></tr>\n");
            }        
        ?>
        </table>
        <br><br>
        <a href="aaCreateAuto1203.php" class="span2">Add New Entry</a><br><br>
        <a href="eLogout1202.php" class="span1">Logout</a>    

    </div>





    <br><br><br><br>
    <p class="par4">    <?= $auth; echo $logo1; ?>    </p>

    <a href="#topg" id="botpg" class="span1"><sup>&rarr; Link to page top</a></sup> <br><br>
    
</body>
</html>