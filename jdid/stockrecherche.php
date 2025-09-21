<?php
include 'dbconn.php';
include 'auth.php';
$searchCategory = isset($_GET['searchCategory']) ? $_GET['searchCategory'] : '';
$searchInput = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';

if (!in_array($searchCategory, ['designation', 'codearticle','observation']) || empty($searchInput)) {
    echo "Invalid search parameters.";
    exit();
}

$searchInputEscaped = mysqli_real_escape_string($conn, $searchInput);

$query = "";
switch ($searchCategory) {
    case 'designation':
        $query = "SELECT * FROM stock WHERE designation LIKE '%$searchInputEscaped%'";
        break;
    case 'codearticle':
        $query = "SELECT * FROM stock WHERE codearticle LIKE '%$searchInputEscaped'";
        break;
    case 'observation':
            $query = "SELECT * FROM stock WHERE observation LIKE '%$searchInputEscaped%'";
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
            background-color: #f8f9fa;
            color: rgb(156,131,33);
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
                    <th>designation</th>
                    <th>format</th>
                    <th>version</th>
                    <th>quantite</th>
                    <th>non_conforme</th>
                    <th>operation</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['codearticle']); ?></td>
                    <td><?php echo htmlspecialchars($row['designation']); ?></td>
                    <td><?php echo htmlspecialchars($row['format']); ?></td>
                    <td><?php echo htmlspecialchars($row['version']); ?></td>
                    <td><?php echo htmlspecialchars($row['quantite']); ?></td>
                    <td><?php echo htmlspecialchars($row['non_conforme']); ?></td>
                    <td>
                        <a href="stocksupdate.php?codearticle=<?php echo htmlspecialchars($row['codearticle']); ?>" class="edit">
                            <i class="material-icons" data-toggle="tooltip" title="Modifier">&#xE254;</i>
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
