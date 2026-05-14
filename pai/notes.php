<?php
include 'includes/db.php';
include 'includes/header.php';


if(isset($_POST['add'])){
    $id_inscription = $_POST['id_inscription'];
    $note = $_POST['note'];

    $stmt = $conn->prepare("INSERT INTO notes (id_inscription, note) VALUES (?, ?)");
    $stmt->bind_param("id", $id_inscription, $note);
    $stmt->execute();
    $stmt->close();
}


if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM notes WHERE id_note=$id");
}


$inscriptions = $conn->query("
SELECT i.id_inscription, e.nom AS etudiant, m.nom AS matiere
FROM inscriptions i
JOIN etudiants e ON i.id_etudiant=e.id_etudiant
JOIN matieres m ON i.id_matiere=m.id_matiere
");


$result = $conn->query("
SELECT n.id_note, e.nom AS etudiant, m.nom AS matiere, n.note
FROM notes n
JOIN inscriptions i ON n.id_inscription=i.id_inscription
JOIN etudiants e ON i.id_etudiant=e.id_etudiant
JOIN matieres m ON i.id_matiere=m.id_matiere
");
?>

<h2>Gestion des notes</h2>
<form method="POST">
<select name="id_inscription" required>
<option value="">Sélectionnez Inscription</option>
<?php while($i = $inscriptions->fetch_assoc()){ echo "<option value='".$i['id_inscription']."'>".$i['etudiant']." - ".$i['matiere']."</option>"; } ?>
</select>

<input type="number" name="note" placeholder="Note (0-20)" step="0.01" min="0" max="20" required>
<button type="submit" name="add">Ajouter</button>
</form>

<table>
<tr><th>ID</th><th>Étudiant</th><th>Matière</th><th>Note</th><th>Actions</th></tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id_note'] ?></td>
<td><?= $row['etudiant'] ?></td>
<td><?= $row['matiere'] ?></td>
<td><?= $row['note'] ?></td>
<td><a href="notes.php?delete=<?= $row['id_note'] ?>" onclick="return confirm('Supprimer cette note ?')">Supprimer</a></td>
</tr>
<?php } ?>
</table>

<?php include 'includes/footer.php'; ?>
