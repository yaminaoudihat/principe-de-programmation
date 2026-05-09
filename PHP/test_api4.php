<?php

require_once 'config/config.php';
require_once 'services/StudentService.php';

$students = StudentService::getAllStudents();

echo "<h1>Liste des étudiants</h1>";

foreach ($students as $student) {
    echo $student['first_name'] . " " . $student['last_name'] . "-" . $student['age'] . "ans<br>";
}