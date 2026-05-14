<?php
include 'includes/db.php';
include 'includes/header.php';


if(isset($_POST['add'])){
    $id_inscription = $_POST['id_inscription'];
    $date_absence = $_POST['date_absence'];
    $justification = $_POST['justification'];

    $stmt = $conn->prepare("INSERT INTO absences (id_inscription, date_absence, justification) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $id_inscription, $date_absence, $justification);
    $stmt->execute();
    $stmt->close();
}


if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM absences WHERE id_absence=$id");
}


$inscriptions = $conn->query("
SELECT i.id_inscription, e.nom AS etudiant, m.nom AS matiere
FROM inscriptions i
JOIN etudiants e ON i.id_etudiant=e.id_etudiant
JOIN matieres m ON i.id_matiere=m.id_matiere
");


$result = $conn->query("
SELECT a.id_absence, e.nom AS etudiant, m.nom AS matiere, a.date_absence, a.justification
FROM absences a
JOIN inscriptions i ON a.id_inscription=i.id_inscription
JOIN etudiants e ON i.id_etudiant=e.id_etudiant
JOIN matieres m ON i.id_matiere=m.id_matiere
");
?>

<h2>Gestion des absences</h2>
<form method="POST">
<select name="id_inscription" required>
<option value="">Sélectionnez Inscription</option>
<?php while($i = $inscriptions->fetch_assoc()){ echo "<option value='".$i['id_inscription']."'>".$i['etudiant']." - ".$i['matiere']."</option>"; } ?>
</select>

<input type="date" name="date_absence" required>
<input type="text" name="justification" placeholder="Justification">
<button type="submit" name="add">Ajouter</button>
</form>

<table>
<tr><th>ID</th><th>Étudiant</th><th>Matière</th><th>Date</th><th>Justification</th><th>Actions</th></tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id_absence'] ?></td>
<td><?= $row['etudiant'] ?></td>
<td><?= $row['matiere'] ?></td>
<td><?= $row['date_absence'] ?></td>
<td><?= $row['justification'] ?></td>
<td><a href="absences.php?delete=<?= $row['id_absence'] ?>" onclick="return confirm('Supprimer cette absence ?')">Supprimer</a></td>
</tr>
<?php } ?>
</table>

<?php include 'includes/footer.php'; ?>
