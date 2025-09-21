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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
body {
    color: rgb(156,131,33);
    background: #f5f5f5;
    font-family: 'Varela Round', sans-serif;
    font-size: 13px;
    margin: 0;
}

.menu-toggle {
    position: fixed;
    top: 20px;
    left: 20px;
    cursor: pointer;
    font-size: 24px;
    color: #fff; 
    background: rgba(0, 0, 0, 0.3); 
    border: none;
    border-radius: 50%;
    padding: 10px;
    z-index: 1000; 
    transition: background 0.3s ease, color 0.3s ease;
}

.menu-toggle:hover {
    background: rgba(0, 0, 0, 0.5); 
    color: #03A9F4; 
}
.sidebar {
    position: fixed;
    top: 0;
    left: -300px; 
    width: 300px;
    height: 100%;
    background-color: #435d7d;
    padding: 20px;
    box-shadow: 4px 0 8px rgba(0, 0, 0, 0.2); 
    display: flex;
    flex-direction: column;
    transition: left 0.3s ease;
    z-index: 999;
    overflow-y: auto;
}

.sidebar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.sidebar-header .close-menu {
    cursor: pointer;
    font-size: 24px;
    color: #fff; 
    transition: color 0.3s ease;
}

.sidebar-header .close-menu:hover {
    color: #03A9F4; 
}

.sidebar-item {
    margin-bottom: 15px;
}

.sidebar-item a {
    text-decoration: none;
    color: #fff; 
    display: block;
    padding: 10px;
    border-radius: 5px;
    transition: background-color 0.3s ease, color 0.3s ease;
}

.sidebar-item a:hover {
    background-color: #2c4a68;
    color: #fff; 
}

.search-container {
    margin-top: 20px;
}

#searchBar {
    display: flex;
    align-items: center;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 10px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    margin-bottom: 15px;
}

#searchInput {
    border: none;
    outline: none;
    flex: 1;
    padding: 5px;
    font-size: 14px;
}

.close-search {
    cursor: pointer;
    font-size: 20px;
    color: #333;
}

.close-search:hover {
    color: #03A9F4;
}
#searchButton {
        background-color: #435d7d;
        border: none;
        border-radius: 50%; 
        padding: 10px; 
        color: white; 
        font-size: 20px;
        cursor: pointer;
        transition: background-color 0.3s, transform 0.2s; 
        margin-top: 80px;
    }
    #searchButton:hover {
        background-color: #0056b3; 
        transform: scale(1.1); 
    }

    #searchButton:focus {
        outline: none;
    }

    #searchButton i {
        margin: 0; 
    }
#searchResults {
    flex: 1;
    overflow-y: auto;
}
#resultsList {
    list-style: none;
    padding: 0;
    margin: 0;
}
#resultsList li {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
    color: #333; 
}
#resultsList li:hover {
    background-color: #03A9F4;
    color: #fff;
    transform: scale(1.02);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2); 
}
.table-responsive {
    margin: 30px 0;
}
.table-wrapper {
    background: #fff;
    padding: 20px 25px;
    border-radius: 3px;
    min-width: 1000px;
    box-shadow: 0 1px 1px rgba(0,0,0,.05);
}
.table-title {
    padding-bottom: 15px;
    background: #435d7d;
    color: #fff;
    padding: 16px 30px;
    min-width: 100%;
    margin: -20px -25px 10px;
    border-radius: 3px 3px 0 0;
}
.table-title h2 {
    margin: 5px 0 0;
    font-size: 24px;
}
.table-title .btn-group {
    float: right;
}
.table-title .btn {
    color: #fff;
    float: right;
    font-size: 13px;
    border: none;
    min-width: 50px;
    border-radius: 2px;
    outline: none !important;
    margin-left: 10px;
}
.table-title .btn i {
    float: left;
    font-size: 21px;
    margin-right: 5px;
}
.table-title .btn span {
    float: left;
    margin-top: 2px;
}
table.table tr th, table.table tr td {
    border-color: #e9e9e9;
    padding: 12px 15px;
    vertical-align: middle;
}
table.table tr th:first-child {
    width: 200px;
}
table.table tr th:last-child {
    width: 100px;
}
table.table-striped tbody tr:nth-of-type(odd) {
    background-color: #fcfcfc;
}
table.table-striped.table-hover tbody tr:hover {
    background: #f5f5f5;
}
table.table th i {
    font-size: 13px;
    margin: 0 5px;
    cursor: pointer;
}
table.table td:last-child i {
    opacity: 0.9;
    font-size: 22px;
    margin: 0 5px;
}
table.table td a {
    font-weight: bold;
    color: #566787;
    display: inline-block;
    text-decoration: none;
    outline: none !important;
}
table.table td a:hover {
    color: #2196F3;
}
table.table td a.edit {
    color: #45e108;
}
table.table td a.delete {
    color: red;
}
table.table td i {
    font-size: 19px;
}
table.table .avatar {
    border-radius: 50%;
    vertical-align: middle;
    margin-right: 10px;
}
.pagination {
    float: right;
    margin: 0 0 5px;
}
.pagination li a {
    border: none;
    font-size: 13px;
    min-width: 30px;
    min-height: 30px;
    color: #999;
    margin: 0 2px;
    line-height: 30px;
    border-radius: 2px !important;
    text-align: center;
    padding: 0 6px;
}
.pagination li a:hover {
    color: #666;
}
.pagination li.active a, .pagination li.active a.page-link {
    background: #03A9F4;
}
.pagination li.active a:hover {
    background: #0397d6;
}
.pagination li.disabled i {
    color: #ccc;
}
.pagination li i {
    font-size: 16px;
    padding-top: 6px;
}
.hint-text {
    float: left;
    margin-top: 10px;
    font-size: 13px;
}
.custom-checkbox {
    position: relative;
}
.custom-checkbox input[type="checkbox"] {
    opacity: 0;
    position: absolute;
    margin: 5px 0 0 3px;
    z-index: 9;
}
.custom-checkbox label:before {
    width: 18px;
    height: 18px;
    content: '';
    margin-right: 10px;
    display: inline-block;
    vertical-align: text-top;
    background: white;
    border: 1px solid #bbb;
    border-radius: 2px;
    box-sizing: border-box;
    z-index: 2;
}
.custom-checkbox input[type="checkbox"]:checked + label:after {
    content: '';
    position: absolute;
    left: 6px;
    top: 3px;
    width: 6px;
    height: 11px;
    border: solid #000;
    border-width: 0 3px 3px 0;
    transform: rotateZ(45deg);
    z-index: 3;
}
.custom-checkbox input[type="checkbox"]:checked + label:before {
    border-color: #03A9F4;
    background: #03A9F4;
}
.custom-checkbox input[type="checkbox"]:checked + label:after {
    border-color: #fff;
}
.custom-checkbox input[type="checkbox"]:disabled + label:before {
    color: #b8b8b8;
    cursor: auto;
    box-shadow: none;
    background: #ddd;
}
.modal .modal-dialog {
    max-width: 400px;
}
.modal .modal-header, .modal .modal-body, .modal .modal-footer {
    padding: 20px 30px;
}
.modal .modal-content {
    border-radius: 3px;
    font-size: 14px;
}
.modal .modal-footer {
    background: #ecf0f1;
    border-radius: 0 0 3px 3px;
}
.modal .modal-title {
    display: inline-block;
}
.modal .form-control {
    border-radius: 2px;
    box-shadow: none;
    border-color: #dddddd;
}
.modal textarea.form-control {
    resize: vertical;
}
.modal .btn {
    border-radius: 2px;
    min-width: 100px;
}
.modal form label {
    font-weight: normal;
}
.crud {
    position: relative;
    left: 40rem;
    top: 10px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

</style>

<script>
	  document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');

    menuToggle.addEventListener('click', function () {
        if (sidebar.style.left === '0px') {
            sidebar.style.left = '-300px';
        } else {
            sidebar.style.left = '0px';
        }
    });
});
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

    document.querySelector('.close-search').addEventListener('click', function() {
        document.getElementById('searchBar').style.display = 'none';
        document.getElementById('searchResults').style.display = 'none';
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
<div id="menuToggle" class="menu-toggle">
    <i class="fa fa-bars"></i>
</div>
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3><br> <br>Menu </h3>
        <button id="searchButton">
           <i class="fa fa-search"></i>
        </button>
    </div>
    <div class="search-container">
        <div id="searchBar">
            <input type="text" id="searchInput" placeholder="Recherche...">
            <span class="close-search" aria-label="Close search">&times;</span>
        </div>
        <div id="searchResults">
            <ul id="resultsList">
                <li class="sidebar-item">
                    <a href="index.php">
                        <i class="fa fa-tachometer-alt"></i> Mouvement
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="arti.php">
                        <i class="fa fa-box"></i> Article
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="tiers.php">
                        <i class="fa fa-users"></i> Tiers
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="machine.php">
                        <i class="fa fa-cogs"></i> Machine
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="stock.php">
                        <i class="fa fa-warehouse"></i> Stock
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="logout.php">
                        <i class="fa fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

	<div class="crud">
		<h1>Mouvement</h1>
	</div>
<div class="container-xl">
	<div class="table-responsive">
		<div class="table-wrapper">
			<div class="table-title">
				
				<div class="row">
					<div class="col-sm-6">
						<h2>@ <b>Tecpap</b></h2>
					</div>
					<div class="col-sm-6">
						<a href="#addmvt" class="btn btn-success" data-toggle="modal"><i class="material-icons">&#xE147;</i> <span>Ajouter nouveau mouvement</span></a>
						<a href="#recherche" class="btn btn-success" data-toggle="modal"><i class="material-icons">search</i> <span>rechercher</span></a>
					</div>
				</div>
			</div>
			
			<table class="table table-striped table-hover">
				<thead>
					<tr>
						
						<th>Code article</th>
						<th>Type mouvement</th>
						<th>Tier</th>
						<th>Prix mouvement</th>
						<th>Machine</th>
                        <th>Date mouvement</th>
                        <th>Numero mouvement</th>
						<th>Dimention</th>
                        <th>Numero bon</th>
                        <th>Quantite</th>
						<th>observation</th>
						<th>operation</th>
					</tr>
				</thead>
				<tbody>
				<?php
			include 'dbconn.php';
			$query = 'SELECT * FROM stj';
			$mysqliquery = mysqli_query($conn, $query);
			while ($result = mysqli_fetch_assoc($mysqliquery)) {
				?>
				<tr>
					<td>
						<?php echo $result['codearticle']; ?>
					</td>
					<td>
						<?php echo $result['typemvt']; ?>
					</td>
					<td>
						<?php echo $result['tiers']; ?>
					</td>
					<td>
						<?php echo $result['prixmvt']; ?>
					</td>
					<td>
						<?php echo $result['machine']; ?>
					</td>
					<td>
						<?php echo $result['datemvt']; ?>
					</td>
					<td>
						<?php echo $result['nummvt']; ?>
					</td>
					<td>
						<?php echo $result['dimension']; ?>
					</td>
					<td>
						<?php echo $result['numbl']; ?>
					</td>
					<td>
						<?php echo $result['quantite']; ?>
					</td>
			
                    <td>
						<?php echo $result['observation']; ?>
					</td>			
					<td>
						<a href="update.php?nummvt=<?php echo $result['nummvt']; ?>" class="edit"><i class="material-icons" data-toggle="tooltip" title="Modifier">&#xE254;</i></a>
						<a href="delete.php?nummvt=<?php echo $result['nummvt']; ?>" class="delete"><i class="material-icons" data-toggle="tooltip" title="Supprimer">&#xE872;</i></a>
					</td>
				</tr>
				<?php
			}
			?>



			
		
					
					
				</tbody>
			</table>
			
	</div>        
</div>

<div id="addmvt" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form method="POST" action="insert.php" >
				<div class="modal-header">						
					<h4 class="modal-title">Ajouter </h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				</div>
				<div class="modal-body">					
				<div class="form-group">
    <label>Code article</label>
	
    <select name="codearticle" class="form-control"  required>
        <option value="">choisis le code de l'article</option>
        <?php
        include 'dbconn.php';
        $result = mysqli_query($conn, "SELECT codearticle FROM article");
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="' . htmlspecialchars($row['codearticle']) . '">' . htmlspecialchars($row['codearticle']) . '</option>';
        }
        ?>
    </select>
</div>


<div class="form-group">
    <label>type mouvement</label>
    <select name="typemvt" class="form-control" required>
        <option value="">choisis le type de mouvement</option>
        <?php
        include 'dbconn.php';
        $result = mysqli_query($conn, "SELECT designation FROM typemvp");
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="' . htmlspecialchars($row['designation']) . '">' . htmlspecialchars($row['designation']) . '</option>';
        }
        ?>
    </select>
</div>
<div class="form-group">
    <label>tiers</label>
    <select name="tiers" class="form-control" >
        <option value="">choisis le code du tier</option>
        <?php
        include 'dbconn.php';
        $result = mysqli_query($conn, "SELECT codetiers FROM tiers");
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="' . htmlspecialchars($row['codetiers']) . '">' . htmlspecialchars($row['codetiers']) . '</option>';
        }
        ?>
    </select>
</div>
					<div class="form-group">
						<label>prix mouvement</label>
						<input type="number"  class="form-control" name="prixmvt" step="0.01" >
					</div>	
                    <div class="form-group">
						<label>machine</label>
						<select name="machine" class="form-control" >
                                 <option value="">choisis la machine</option>
                                      <?php
        
                                     include 'dbconn.php';
                                       $result = mysqli_query($conn, "SELECT codemachine FROM machine");
                                      while ($row = mysqli_fetch_assoc($result)) {
                                      echo '<option value="' . htmlspecialchars($row['codemachine']) . '">' . htmlspecialchars($row['codemachine']) . '</option>';
                                        }
                                      ?>
                             </select>
					</div>			
                    <div class="form-group">
						<label>date de mouvement</label>
						<input type="date"  class="form-control" name="datemvt" required>
					</div>	
					<div class="form-group">
						<label>dimension</label>
						<input type="text"  class="form-control" name="dimension" required>
					</div>
                    <div class="form-group">
						<label>Numero bon</label>
						<input type="text"  class="form-control" name="numbl" >
					</div>
                    <div class="form-group">
						<label>Quantite</label>
						<input type="number"  class="form-control" name="quantite" >
					</div>
					<div class="form-group">
						<label>observation</label>
						<select name="observation" class="form-control" >
                                 <option value="TECPAP">TECPAP</option>
								 <option value="CLIENT">CLIENT</option>  
                             </select>
					</div>		
				</div>
				<div class="modal-footer">
					<input type="button" class="btn btn-default" data-dismiss="modal" value="Annuler">
					<input type="submit" name="submit" class="btn btn-success" value="Ajouter">
				</div>
			</form>
		</div>
	</div>
</div>


<div  id="recherche" class="modal fade" id="searchModal" tabindex="-1" role="dialog" aria-labelledby="searchModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="searchModalLabel">Recherche</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="searchForm" method="GET" action="rechercheindex.php">
                            <div class="form-group">
                                <label for="searchCategory">Choisissez un champ de recherche:</label>
                                <select class="form-control" id="searchCategory" name="searchCategory" required>
                                    <option value="">Sélectionner un champ</option>
                                    <option value="type">Type de mouvement</option>
									<option value="tiers">tiers</option>
                                    <option value="codearticle">Code Article</option>
									<option value="numbl">num bon</option>
									
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="searchInput">Entrez votre recherche:</label>
                                <input type="text" class="form-control" id="searchInput" name="searchInput" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Rechercher</button>
                        </form>
                    </div>
                </div>
            </div>
</body>
</html>