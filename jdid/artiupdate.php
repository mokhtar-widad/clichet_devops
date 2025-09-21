<?php
include 'dbconn.php';
include 'auth.php';

if (isset($_GET['codearticle']) && !empty($_GET['codearticle'])) {
    $codearticle = mysqli_real_escape_string($conn, $_GET['codearticle']);
    $query = "SELECT * FROM article WHERE codearticle = '$codearticle'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $article = mysqli_fetch_assoc($result);

        if (isset($_POST['submit'])) {
            $type = mysqli_real_escape_string($conn, $_POST['type']);
            $designation = mysqli_real_escape_string($conn, $_POST['designation']);
            $code_pere = mysqli_real_escape_string($conn, $_POST['code_pere']);
            $format = mysqli_real_escape_string($conn, $_POST['format']);
            $version = mysqli_real_escape_string($conn, $_POST['version']);

            $updateQuery = "UPDATE article SET type='$type', designation='$designation', code_pere='$code_pere', format='$format', version='$version' WHERE codearticle='$codearticle'";
            $updateResult = mysqli_query($conn, $updateQuery);


            if ($updateResult) {
                echo '<script>window.location.replace("arti.php");</script>';
            } else {
                echo 'Not Updated. Error: ' . mysqli_error($conn);
            }
        }
    } else {
        echo 'Error fetching article: ' . mysqli_error($conn);
    }
} else {
    echo 'Invalid codearticle';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>GESTION CLICHE</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="style.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
<style>
body {
	color: rgb(156,131,33);
	background: #f5f5f5;
	font-family: 'Varela Round', sans-serif;
	font-size: 13px;
}
</style>
</head>
<body>

<div style="font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif; text-align: center; font-size: 30px; position: relative; top: 150px;">
<a href="#editEmployeeModal" class="edit" data-toggle="modal">Click ici pour modifier<i class="material-icons" data-toggle="tooltip" title="Update">&#xE254;</i></a>
</div>

<div id="editEmployeeModal" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form method="POST" action="">
				<div class="modal-header">						
					<h4 class="modal-title">Modification des données</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				</div>
				<div class="modal-body">					
					<div class="form-group">
						<label>Type</label>
						<input type="text" name="type" class="form-control" value="<?php echo isset($article['type']) ? $article['type'] : ''; ?>" required>
					</div>
					<div class="form-group">
						<label>Designation</label>
						<input type="text" name="designation" class="form-control" value="<?php echo isset($article['designation']) ? $article['designation'] : ''; ?>" required>
					</div>
					<div class="form-group">
						<label>Code Père</label>
						<select type="text"  class="form-control" name="code_pere" >
                <option value="">Selectionner le  Code Père</option>
                
                <?php
                
                include 'dbconn.php';
                $query = "SELECT codearticle FROM article Where type LIKE 'cliche'";
                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<option value="' . $row['codearticle'] . '">' . $row['codearticle'] . '</option>';
                }
                
                ?>
            </select>
					</div>
					<div class="form-group">
						<label>Format</label>
						<input type="text" name="format" class="form-control" value="<?php echo isset($article['format']) ? $article['format'] : ''; ?>" required>
					</div>
					<div class="form-group">
						<label>Version</label>
						<input type="text" name="version" class="form-control" value="<?php echo isset($article['version']) ? $article['version'] : ''; ?>" required>
					</div>					
				</div>
				<div class="modal-footer">
					<input type="button" class="btn btn-default" data-dismiss="modal" value="Annuler">
					<input type="submit" name="submit" class="btn btn-info" value="Sauvgarder">
				</div>
			</form>
		</div>
	</div>
</div>


</body>
</html>
