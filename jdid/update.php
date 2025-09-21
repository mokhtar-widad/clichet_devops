<?php include 'auth.php';?>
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
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<style>
body {
	color: rgb(156,131,33);
	background: #f5f5f5;
	font-family: 'Varela Round', sans-serif;
	font-size: 13px;
}
</style>
<script>
$(document).ready(function() {
    $('select').select2({
        width: '100%'
    });

    $('[data-toggle="tooltip"]').tooltip();

    var checkbox = $('table tbody input[type="checkbox"]');
    $("#selectAll").click(function(){
        if(this.checked){
            checkbox.each(function(){
                this.checked = true;                        
            });
        } else{
            checkbox.each(function(){
                this.checked = false;                        
            });
        } 
    });
    checkbox.click(function(){
        if(!this.checked){
            $("#selectAll").prop("checked", false);
        }
    });

    document.getElementById('searchButton').addEventListener('click', function() {
        var searchBar = document.getElementById('searchBar');
        var searchResults = document.getElementById('searchResults');
        var isVisible = searchBar.style.display === 'flex';
        searchBar.style.display = isVisible ? 'none' : 'flex';
        searchResults.style.display = isVisible ? 'none' : 'block';
        if (!isVisible) {
            document.getElementById('searchInput').focus();
        }
    });

    document.getElementById('searchInput').addEventListener('input', function() {
        var filter = this.value.toLowerCase();
        var resultsList = document.getElementById('resultsList');
        var items = Array.from(resultsList.getElementsByTagName('li'));

        items.forEach(function(item) {
            var text = item.textContent.toLowerCase();
            if (text.startsWith(filter)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
});
</script>
</head>
<body>
<?php
include 'dbconn.php';

if(isset($_GET['nummvt']) && !empty($_GET['nummvt'])) {
    $nummvt = mysqli_real_escape_string($conn, $_GET['nummvt']);
    $query = "SELECT * FROM stj WHERE nummvt = '$nummvt'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if($row) {
        if(isset($_POST['submit'])){
            $typemvt = mysqli_real_escape_string($conn, $_POST['typemvt']);
            $tiers = mysqli_real_escape_string($conn, $_POST['tiers']);
            $prixmvt = mysqli_real_escape_string($conn, $_POST['prixmvt']);
            $machine = mysqli_real_escape_string($conn, $_POST['machine']);
			$quantite = mysqli_real_escape_string($conn, $_POST['quantite']);

            $updatequery = "UPDATE stj SET machine ='$machine', typemvt ='$typemvt', tiers ='$tiers', prixmvt='$prixmvt',quantite='$quantite' WHERE nummvt = '$nummvt'";
            $updateResult = mysqli_query($conn, $updatequery);

            if($updateResult) {
                ?>
                <script>
                    window.location.replace("index.php");
                </script>
                <?php 
            } else {
                echo 'Not Updated. Error: ' . mysqli_error($conn);
            }
        }
    } else {
        echo 'Invalid nummvt';
    }
} else {
    echo 'Invalid nummvt';
}
?>
<div style="font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif; text-align: center; font-size: 30px; position: relative; top: 150px;">
<a href="#editEmployeeModal" class="edit" data-toggle="modal">Clicker ici pour modifier<i class="material-icons" data-toggle="tooltip" title="modifier">&#xE254;</i></a>
</div>

<div id="editEmployeeModal" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form method="POST" action="">
				<div class="modal-header">						
					<h4 class="modal-title">modifier les données</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				</div>
				<div class="modal-body">	
                    <?php if(isset($row)) { ?>				
					<div class="form-group">
						<label>Type Mouvement</label>
						<select name="typemvt" class="form-control" required>
                           <option value="">choisis le mouvement</option>
                                <?php
                                  $result_typemvp = mysqli_query($conn, "SELECT designation FROM typemvp");
                                   while ($typemvp_row = mysqli_fetch_assoc($result_typemvp)) {
									   $selected = ($typemvp_row['designation'] == $row['typemvt']) ? 'selected' : '';
									   echo '<option value="' . htmlspecialchars($typemvp_row['designation']) . '" ' . $selected . '>' . htmlspecialchars($typemvp_row['designation']) . '</option>';
                                 }
                                 ?>
                         </select>
				    </div>
					
					<div class="form-group">
                        <label>Tiers</label>
                             <select name="tiers" class="form-control" required>
                                 <option value="">choisis le code du tier</option>
                                      <?php
                                      $result_tiers = mysqli_query($conn, "SELECT codetiers FROM tiers");
                                      while ($tiers_row = mysqli_fetch_assoc($result_tiers)) {
										$selected = ($tiers_row['codetiers'] == $row['tiers']) ? 'selected' : '';
                                        echo '<option value="' . htmlspecialchars($tiers_row['codetiers']) . '" ' . $selected . '>' . htmlspecialchars($tiers_row['codetiers']) . '</option>';
                                        }
                                      ?>
                             </select>
                     </div>
					<div class="form-group">
						<label>Prix Mouvement</label>
						<input type="number" name="prixmvt" step="0.01" class="form-control" value="<?php echo htmlspecialchars($row['prixmvt']); ?>" >
					</div>
					<div class="form-group">
						<label>Machine</label>
						<select name="machine" class="form-control" >
                                 <option value="">choisis la machine</option>
                                      <?php
                                       $result_machine = mysqli_query($conn, "SELECT codemachine FROM machine");
                                      while ($machine_row = mysqli_fetch_assoc($result_machine)) {
										$selected = ($machine_row['codemachine'] == $row['machine']) ? 'selected' : '';
                                        echo '<option value="' . htmlspecialchars($machine_row['codemachine']) . '" ' . $selected . '>' . htmlspecialchars($machine_row['codemachine']) . '</option>';
                                        }
                                      ?>
                             </select>
                    </div>
					<div class="form-group">
						<label>Quantite</label>
						<input type="number" name="quantite" class="form-control" value="<?php echo htmlspecialchars($row['quantite']); ?>" required>
					</div>	
                    <?php } else { ?>
                        <p>Invalide nummvt</p>
                    <?php } ?>				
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
