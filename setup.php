<?php

require_once __DIR__ . '/src/Database.php';

echo "Inicializando base de datos...\n";
$db = Database::getInstance();
$db->initTables();
echo "Base de datos lista.\n";
