<?php
$pdo = new PDO('mysql:host=localhost;dbname=club_deportivo;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
date_default_timezone_set('Europe/Madrid');
