<?php
include 'includes/db.php';
include 'includes/header.php';

// Ajouter matière
if(isset($_POST['add'])){
    $nom = $_POST['nom'];
    $id_departement = $_POST['id_departement'];
    $id_enseignant = $_POST['id_enseignant'];

    $stmt = $conn->prepare("INSERT INTO matieres (nom, id_departement, id_enseignant) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $nom, $id_departement, $id_enseignant);
    $stmt->execute();
    $stmt->close();
}

// Supprimer matière
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM matieres WHERE id_matiere=$id");
}

// Liste pour formulaire
$departements = $conn->query("SELECT * FROM departements");
$enseignants = $conn->query("SELECT * FROM enseignants");

// Liste matières
$result = $conn->query("
SELECT m.id_matiere, m.nom, d.nom AS departement, e.nom AS enseignant
FROM matieres m
LEFT JOIN departements d ON m.id_departement=d.id_departement
LEFT JOIN enseignants e ON m.id_enseignant=e.id_enseignant
");
?>

<h2>Gestion des matières</h2>
<form method="POST">
<input type="text" name="nom" placeholder="Nom matière" required>
<select name="id_departement" required>
<option value="">Département</option>
<?php while($d = $departements->fetch_assoc()) { echo "<option value='".$d['id_departement']."'>".$d['nom']."</option>"; } ?>
</select>
<select name="id_enseignant" required>
<option value="">Enseignant</option>
<?php while($e = $enseignants->fetch_assoc()) { echo "<option value='".$e['id_enseignant']."'>".$e['nom']."</option>"; } ?>
</select>
<button type="submit" name="add">Ajouter</button>
</form>

<table>
<tr><th>ID</th><th>Nom</th><th>Département</th><th>Enseignant</th><th>Actions</th></tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id_matiere'] ?></td>
<td><?= $row['nom'] ?></td>
<td><?= $row['departement'] ?></td>
<td><?= $row['enseignant'] ?></td>
<td><a href="matieres.php?delete=<?= $row['id_matiere'] ?>" onclick="return confirm('Supprimer cette matière ?')">Supprimer</a></td>
</tr>
<?php } ?>
</table>

<?php include 'includes/footer.php'; ?>
