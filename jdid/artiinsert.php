<?php
include 'dbconn.php';
include 'auth.php';


if (isset($_POST['submit'])) {
    $codearticle = mysqli_real_escape_string($conn, $_POST['codearticle']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $code_pere = mysqli_real_escape_string($conn, $_POST['code_pere']);
    $format = mysqli_real_escape_string($conn, $_POST['format']);
    $version = mysqli_real_escape_string($conn, $_POST['version']);

    $insertquery = "INSERT INTO article (codearticle, type, designation, code_pere, format, version)
                    VALUES ('$codearticle', '$type', '$designation', '$code_pere', '$format', '$version')";
    $mysqliquery = mysqli_query($conn, $insertquery);
    if ($mysqliquery) {
        echo '<script>window.location.replace("arti.php");</script>';
    } else {
        echo 'Not Inserted';
    }
}
?>
