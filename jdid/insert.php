<?php
include 'dbconn.php';
 include 'auth.php';
if (isset($_POST['submit'])) {

    $codearticle = mysqli_real_escape_string($conn, $_POST['codearticle']);
    $typemvt = mysqli_real_escape_string($conn, $_POST['typemvt']);
    $tiers = mysqli_real_escape_string($conn, $_POST['tiers']);
    $prixmvt = mysqli_real_escape_string($conn, $_POST['prixmvt']);
    $machine = mysqli_real_escape_string($conn, $_POST['machine']);
    $datemvt = mysqli_real_escape_string($conn, $_POST['datemvt']);
    $numbl = mysqli_real_escape_string($conn, $_POST['numbl']);
    $quantite = mysqli_real_escape_string($conn, $_POST['quantite']);
    $dimension = mysqli_real_escape_string($conn, $_POST['dimension']);
    $observation = mysqli_real_escape_string($conn, $_POST['observation']);


    $insertquery = "INSERT INTO stj (codearticle, typemvt, tiers, prixmvt, machine, datemvt, numbl, quantite, dimension, observation) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?,?)";
    $stmt = $conn->prepare($insertquery);
    
    if ($stmt) {
        $stmt->bind_param("sssssssiss", $codearticle, $typemvt, $tiers, $prixmvt, $machine, $datemvt, $numbl, $quantite, $dimension, $observation);

        if ($stmt->execute()) {

            if ($typemvt === 'entree') {
                $updatequery = "UPDATE stock SET quantite = quantite + ? WHERE codearticle = ?";
            } elseif ($typemvt === 'sortie' or $typemvt === 'non conforme') {
                $updatequery = "UPDATE stock SET quantite = quantite - ? WHERE codearticle = ?";
            }

            if (isset($updatequery)) {
                $update_stmt = $conn->prepare($updatequery);

                if ($update_stmt) {

                    $update_stmt->bind_param("is", $quantite, $codearticle);

                    if (!$update_stmt->execute()) {
                        echo 'Erreur lors de la mise à jour du stock : ' . $update_stmt->error;
                    }

                    $update_stmt->close();
                } else {
                    echo 'Erreur de préparation de la requête de mise à jour : ' . $conn->error;
                }
            }

            echo '<script>window.location.replace("index.php");</script>';
        } else {
            echo 'Not Inserted. Error: ' . $stmt->error;
        }

        $stmt->close();
    } else {
        echo 'Erreur de préparation de la requête d\'insertion : ' . $conn->error;
    }
}
mysqli_close($conn);
?>
