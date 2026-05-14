<?php
include 'includes/db.php';
include 'includes/header.php';

// Ajouter étudiant
if(isset($_POST['add'])){
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $date_naissance = $_POST['date_naissance'];
    $niveau = $_POST['niveau'];

    $stmt = $conn->prepare("INSERT INTO etudiants (nom, prenom, email, date_naissance, niveau) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nom, $prenom, $email, $date_naissance, $niveau);
    $stmt->execute();
    $stmt->close();
}

// Supprimer étudiant
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM etudiants WHERE id_etudiant=$id");
}

// Récupérer étudiants
$result = $conn->query("SELECT * FROM etudiants");
?>

<h2>Gestion des étudiants</h2>
<form method="POST">
<input type="text" name="nom" placeholder="Nom" required>
<input type="text" name="prenom" placeholder="Prénom" required>
<input type="email" name="email" placeholder="Email" required>
<input type="date" name="date_naissance">
<input type="text" name="niveau" placeholder="Niveau">
<button type="submit" name="add">Ajouter</button>
</form>

<table>
<tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Actions</th></tr>
<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<td><?= $row['id_etudiant'] ?></td>
<td><?= $row['nom'] ?></td>
<td><?= $row['prenom'] ?></td>
<td><?= $row['email'] ?></td>
<td><a href="etudiants.php?delete=<?= $row['id_etudiant'] ?>" onclick="return confirm('Supprimer cet étudiant ?')">Supprimer</a></td>
</tr>
<?php } ?>
</table>

<?php include 'includes/footer.php'; ?>
