<?php
include 'includes/db.php';
include 'includes/header.php';

// Ajouter inscription
if(isset($_POST['add'])){
    $id_etudiant = $_POST['id_etudiant'];
    $id_matiere = $_POST['id_matiere'];

    $stmt = $conn->prepare("INSERT INTO inscriptions (id_etudiant, id_matiere) VALUES (?, ?)");
    $stmt->bind_param("ii", $id_etudiant, $id_matiere);
    $stmt->execute();
    $stmt->close();
}

// Supprimer inscription
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM inscriptions WHERE id_inscription=$id");
}


$etudiants = $conn->query("SELECT * FROM etudiants");
$matieres = $conn->query("SELECT * FROM matieres");


$result = $conn->query("
SELECT i.id_inscription, e.nom AS etudiant, m.nom AS matiere
FROM inscriptions i
JOIN etudiants e ON i.id_etudiant=e.id_etudiant
JOIN matieres m ON i.id_matiere=m.id_matiere
");
?>

<h2>Gestion des inscriptions</h2>
<form method="POST">
<select name="id_etudiant" required>
<option value="">Sélectionnez Étudiant</option>
<?php while($e = $etudiants->fetch_assoc()){ echo "<option value='".$e['id_etudiant']."'>".$e['nom']." ".$e['prenom']."</option>"; } ?>
</select>

<select name="id_matiere" required>
<option value="">Sélectionnez Matière</option>
<?php while($m = $matieres->fetch_assoc()){ echo "<option value='".$m['id_matiere']."'>".$m['nom']."</option>"; } ?>
</select>

<button type="submit" name="add">Ajouter</button>
</form>

<table>
<tr><th>ID</th><th>Étudiant</th><th>Matière</th><th>Actions</th></tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id_inscription'] ?></td>
<td><?= $row['etudiant'] ?></td>
<td><?= $row['matiere'] ?></td>
<td><a href="inscriptions.php?delete=<?= $row['id_inscription'] ?>" onclick="return confirm('Supprimer cette inscription ?')">Supprimer</a></td>
</tr>
<?php } ?>
</table>

<?php include 'includes/footer.php'; ?>
