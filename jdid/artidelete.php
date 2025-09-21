<?php
include 'dbconn.php';
include 'auth.php';
if (isset($_POST['confirm_delete']) && $_POST['confirm_delete'] == '1') {
    if (isset($_POST['codearticle']) && !empty($_POST['codearticle'])) {
        $codearticle = mysqli_real_escape_string($conn, $_POST['codearticle']);

        $stmt = $conn->prepare("DELETE FROM article WHERE codearticle = ?");
        $stmt->bind_param("s", $codearticle);

        if ($stmt->execute()) {
            ?>
            <script>
                window.location.replace("arti.php");
            </script>
            <?php 
        } else {
            echo 'Not deleted: ' . $stmt->error;
        }

        $stmt->close();
        $conn->close();
        exit;
    } else {
        echo 'Invalid codearticle';
        exit;
    }
} elseif (isset($_GET['codearticle']) && !empty($_GET['codearticle'])) {

    $codearticle = mysqli_real_escape_string($conn, $_GET['codearticle']);
} else {
    echo 'Invalid request';
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirmation du suppression</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e9ecef;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
            max-width: 450px;
            width: 100%;
            border: 1px solid #dee2e6;
        }
        h1 {
            font-size: 28px;
            color: #343a40;
            margin-bottom: 20px;
            font-weight: 600;
        }
        p {
            font-size: 18px;
            color: #495057;
            margin-bottom: 30px;
        }
        .button-container {
            display: flex;
            justify-content: center;
            gap: 10px; 
        }
        .button {
            border: none;
            border-radius: 6px;
            color: #ffffff;
            cursor: pointer;
            font-size: 16px;
            padding: 12px 24px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease;
        }
        .button.confirm {
            background-color: #28a745; 
        }
        .button.confirm:hover {
            background-color: #218838;
        }
        .button.confirm:active {
            background-color: #1e7e34;
        }
        .button.cancel {
            background-color: #dc3545; 
        }
        .button.cancel:hover {
            background-color: #c82333;
        }
        .button.cancel:active {
            background-color: #bd2130;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Confirmer la suppression</h1>
        <p>Êtes-vous sûr de vouloir supprimer cet article ?</p>
        <form method="post">
            <input type="hidden" name="codearticle" value="<?php echo htmlspecialchars($codearticle); ?>">
            <input type="hidden" name="confirm_delete" value="1">
            <div class="button-container">
                <button type="submit" class="button confirm">Oui, Supprimer</button>
                <a href="arti.php" class="button cancel">Non, Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>

