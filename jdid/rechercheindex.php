<?php
include 'dbconn.php';
 include 'auth.php';
$searchCategory = isset($_GET['searchCategory']) ? $_GET['searchCategory'] : '';
$searchInput = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';


if (!in_array($searchCategory, ['type', 'tiers','codearticle','numbl']) || empty($searchInput)) {
    echo "Invalid search parameters.";
    exit();
}

$searchInputEscaped = mysqli_real_escape_string($conn, $searchInput);

$query = "";
switch ($searchCategory) {
    case 'type':
        $query = "SELECT *
                  FROM stj
                  WHERE typemvt LIKE '%$searchInputEscaped'";
        break;
        case 'numbl':
            $query = "SELECT *
                      FROM stj
                      WHERE numbl LIKE '%$searchInputEscaped'";
            break;
        case 'tiers':
            $query = "SELECT *
                      FROM stj
                     
                      WHERE tiers LIKE '%$searchInputEscaped'";
            break;
    case 'codearticle':
        $query = "SELECT *
                  FROM stj
                  
                  WHERE stj.codearticle LIKE '%$searchInputEscaped' ";
        break;
}

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Resultat de recherche</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body {
     color: rgb(156,131,33);
	background: #f5f5f5;
	font-family: 'Varela Round', sans-serif;
        }
        .container {
            background: #fff;
	padding: 20px 25px;
	border-radius: 3px;
	min-width: 1200px;
	box-shadow: 0 1px 1px rgba(0,0,0,.05);
        }
        .table {
            margin-top: 20px;
            border-color: #e9e9e9;
	padding: 12px 15px;
	vertical-align: middle;
        }
        .table th, .table td {
            text-align: center;
            font-size: 15px;
	margin: 0 5px;
	cursor: pointer;
        }
        .table thead th {
            background-color: #435d7d;
            color: #ffffff;
        }
        .table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .table tbody tr:hover {
            background-color: #e9ecef;
        }
        .no-results {
            text-align: center;
            font-size: 1.25rem;
            color: #6c757d;
            margin-top: 20px;
        }
        table.table td a.edit {
            color: #45e108;
        }
        table.table td a.delete {
            color: red;
        }
    </style>
</head>
<body>
<div class="container">
    <h1 class="text-center">Resultats de recherche</h1>
    <?php if (mysqli_num_rows($result) > 0): ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Code article</th>
                    <th>Type mouvement</th>
                    <th>Tier</th>
                    <th>Prix mouvement</th>
                    <th>Machine</th>
                    <th>Date mouvement</th>
                    <th>Numero mouvement</th>
                    <th>Numero bon</th>
                    <th>Quantite</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['codearticle']); ?></td>
                    <td><?php echo htmlspecialchars($row['typemvt']); ?></td>
                    <td><?php echo htmlspecialchars($row['tiers']); ?></td>
                    <td><?php echo htmlspecialchars($row['prixmvt']); ?></td>
                    <td><?php echo htmlspecialchars($row['machine']); ?></td>
                    <td><?php echo htmlspecialchars($row['datemvt']); ?></td>
                    <td><?php echo htmlspecialchars($row['nummvt']); ?></td>
                    <td><?php echo htmlspecialchars($row['numbl']); ?></td>
                    <td><?php echo htmlspecialchars($row['quantite']); ?></td>

                    <td>
                        <a href="update.php?nummvt=<?php echo htmlspecialchars($row['nummvt']); ?>" class="edit">
                            <i class="material-icons" data-toggle="tooltip" title="Modifier">&#xE254;</i>
                        </a>
                        <a href="delete.php?nummvt=<?php echo htmlspecialchars($row['nummvt']); ?>" class="delete">
                            <i class="material-icons" data-toggle="tooltip" title="Supprimer">&#xE872;</i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="no-results">Aucun résultat trouvé.</p>
    <?php endif; ?>
</div>
</body>
</html>
