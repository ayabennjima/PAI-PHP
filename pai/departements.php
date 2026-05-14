<?php
include 'includes/db.php';
include 'includes/header.php';


if(isset($_POST['add'])){
    $nom = $_POST['nom'];
    $stmt = $conn->prepare("INSERT INTO departements (nom) VALUES (?)");
    $stmt->bind_param("s", $nom);
    $stmt->execute();
    $stmt->close();
}


if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM departements WHERE id_departement=$id");
}


$result = $conn->query("SELECT * FROM departements");
?>

<h2>Gestion des départements</h2>
<form method="POST">
<input type="text" name="nom" placeholder="Nom département" required>
<button type="submit" name="add">Ajouter</button>
</form>

<table>
<tr><th>ID</th><th>Nom</th><th>Actions</th></tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id_departement'] ?></td>
<td><?= $row['nom'] ?></td>
<td><a href="departements.php?delete=<?= $row['id_departement'] ?>" onclick="return confirm('Supprimer ce département ?')">Supprimer</a></td>
</tr>
<?php } ?>
</table>

<?php include 'includes/footer.php'; ?>
