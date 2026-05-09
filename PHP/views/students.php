<h1>Liste des étudiants</h1>
<ul>
<?php foreach ($students as $student): ?>
    <li><?= $student['first_name'] ?> <?= $student['last_name'] ?></li>
<?php endforeach; ?>
</ul>