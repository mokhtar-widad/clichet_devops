<?php
include 'dbconn.php';
include 'auth.php';
if (isset($_POST['submit'])) {
    $codemachine = mysqli_real_escape_string($conn, $_POST['codemachine']);
   
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);

    $insertquery = "INSERT INTO machine (codemachine, designation) VALUES ('$codemachine', '$designation')";
    $mysqliquery = mysqli_query($conn, $insertquery);

    if ($mysqliquery) {
        echo '<script>window.location.replace("machine.php");</script>';
    } else {
        echo 'Not Inserted. Error: ' . mysqli_error($conn);
    }
}
?>