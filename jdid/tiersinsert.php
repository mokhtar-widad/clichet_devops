<?php
include 'dbconn.php';
include 'auth.php';
if (isset($_POST['submit'])) {
    $codetiers = mysqli_real_escape_string($conn, $_POST['codetiers']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $raison_social = mysqli_real_escape_string($conn, $_POST['raison_social']);
   

    $insertquery = "INSERT INTO tiers (codetiers, type, raison_social) VALUES ('$codetiers', '$type', '$raison_social')";
    $mysqliquery = mysqli_query($conn, $insertquery);

    if ($mysqliquery) {
        echo '<script>window.location.replace("tiers.php");</script>';
    } else {
        echo 'Not Inserted. Error: ' . mysqli_error($conn);
    }
}
?>
