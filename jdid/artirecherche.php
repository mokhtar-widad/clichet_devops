<?php
include 'dbconn.php';
 include 'auth.php';
$searchInput = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';

if (empty($searchInput)) {
    echo "Invalid search parameters.";
    exit();
}

$searchInputEscaped = mysqli_real_escape_string($conn, $searchInput);


$query = "SELECT *
          FROM article
          WHERE article.designation LIKE '%$searchInputEscaped%'";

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
            background-color: #f8f9fa;
            color: rgb(156, 131, 33);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            margin-top: 20px;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .table {
            margin-top: 20px;
        }
        .table th, .table td {
            text-align: center;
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
    <h1 class="text-center">Resultat de recherche</h1>
    <?php if (mysqli_num_rows($result) > 0): ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Code article</th>
                    <th>Designation</th>
                    <th>Type </th>
                    <th>format</th>
                    <th>version</th>
                    <th>Code Pere</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['codearticle']); ?></td>
                    <td><?php echo htmlspecialchars($row['designation']); ?></td>
                    <td><?php echo htmlspecialchars($row['type']); ?></td>
                    <td><?php echo htmlspecialchars($row['format']); ?></td>
                    <td><?php echo htmlspecialchars($row['version']); ?></td>
                    <td><?php echo htmlspecialchars($row['code_pere']); ?></td>

                    <td>
                        <a href="artiupdate.php?codearticle=<?php echo htmlspecialchars($row['codearticle']); ?>" class="edit">
                            <i class="material-icons" data-toggle="tooltip" title="Modifier">&#xE254;</i>
                        </a>
                        <a href="artidelete.php?codearticle=<?php echo htmlspecialchars($row['codearticle']); ?>" class="delete">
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
