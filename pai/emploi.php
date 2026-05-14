<?php
include 'includes/db.php';
include 'includes/header.php';

// Ajouter emploi du temps
if(isset($_POST['add'])){
    $id_matiere = $_POST['id_matiere'];
    $jour = $_POST['jour'];
    $heure_debut = $_POST['heure_debut'];
    $heure_fin = $_POST['heure_fin'];

    $stmt = $conn->prepare("INSERT INTO emploi_du_temps (id_matiere, jour, heure_debut, heure_fin) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $id_matiere, $jour, $heure_debut, $heure_fin);
    $stmt->execute();
    $stmt->close();
}

// Supprimer emploi
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM emploi_du_temps WHERE id_emploi=$id");
}

// Liste matières pour formulaire
$matieres = $conn->query("SELECT * FROM matieres");

// Liste emploi du temps
$result = $conn->query("
SELECT e.id_emploi, m.nom AS matiere, e.jour, e.heure_debut, e.heure_fin
FROM emploi_du_temps e
JOIN matieres m ON e.id_matiere=m.id_matiere
");
?>

<h2>Emploi du temps</h2>
<form method="POST">
<select name="id_matiere" required>
<option value="">Sélectionnez Matière</option>
<?php while($m = $matieres->fetch_assoc()){ echo "<option value='".$m['id_matiere']."'>".$m['nom']."</option>"; } ?>
</select>

<select name="jour" required>
<option value="">Jour</option>
<option value="Lundi">Lundi</option>
<option value="Mardi">Mardi</option>
<option value="Mercredi">Mercredi</option>
<option value="Jeudi">Jeudi</option>
<option value="Vendredi">Vendredi</option>
<option value="Samedi">Samedi</option>
</select>

<input type="time" name="heure_debut" required>
<input type="time" name="heure_fin" required>
<button type="submit" name="add">Ajouter</button>
</form>

<table>
<tr><th>ID</th><th>Matière</th><th>Jour</th><th>Heure Début</th><th>Heure Fin</th><th>Actions</th></tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id_emploi'] ?></td>
<td><?= $row['matiere'] ?></td>
<td><?= $row['jour'] ?></td>
<td><?= $row['heure_debut'] ?></td>
<td><?= $row['heure_fin'] ?></td>
<td><a href="emploi.php?delete=<?= $row['id_emploi'] ?>" onclick="return confirm('Supprimer cet emploi ?')">Supprimer</a></td>
</tr>
<?php } ?>
</table>

<?php include 'includes/footer.php'; ?>
