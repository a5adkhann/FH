<?php
include("./config/db.php");

if(isset($_POST['submit'])){
    $data = [$_POST['name'], $_POST['message']];

    $insert_query = "INSERT INTO records(record_name, record_message) VALUES('$data[0]', '$data[1]')";
    $execute = mysqli_query($connection, $insert_query);

    if($execute){
        echo "Done";
        header("location: index.php");
    }
    else {
        echo "Warsi";
    }
}


?>