<?php
include 'includes/db.php';
include 'includes/header.php';

// Ajouter enseignant
if(isset($_POST['add'])){
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("INSERT INTO enseignants (nom, prenom, email) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nom, $prenom, $email);
    $stmt->execute();
    $stmt->close();
}

// Supprimer enseignant
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM enseignants WHERE id_enseignant=$id");
}

// Récupérer enseignants
$result = $conn->query("SELECT * FROM enseignants");
?>

<h2>Gestion des enseignants</h2>
<form method="POST">
<input type="text" name="nom" placeholder="Nom" required>
<input type="text" name="prenom" placeholder="Prénom" required>
<input type="email" name="email" placeholder="Email" required>
<button type="submit" name="add">Ajouter</button>
</form>

<table>
<tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Actions</th></tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id_enseignant'] ?></td>
<td><?= $row['nom'] ?></td>
<td><?= $row['prenom'] ?></td>
<td><?= $row['email'] ?></td>
<td><a href="enseignants.php?delete=<?= $row['id_enseignant'] ?>" onclick="return confirm('Supprimer cet enseignant ?')">Supprimer</a></td>
</tr>
<?php } ?>
</table>

<?php include 'includes/footer.php'; ?>
