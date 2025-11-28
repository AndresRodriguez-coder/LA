<?php

require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/User.php';

try {
    echo "Probando conexión a la base de datos...\n";
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    echo "Conexión exitosa.\n";

    $userModel = new User();

    // Crear un usuario de prueba si no existe
    $testEmail = 'test@example.com';
    $existingUser = $userModel->findByEmail($testEmail);

    if (!$existingUser) {
        echo "Creando usuario de prueba...\n";
        if ($userModel->create('Test User', $testEmail, 'password123')) {
            echo "Usuario creado exitosamente.\n";
        } else {
            echo "Error al crear usuario.\n";
        }
    } else {
        echo "El usuario de prueba ya existe.\n";
    }

    // Listar usuarios
    echo "\nListado de usuarios:\n";
    $users = $userModel->getAll();
    foreach ($users as $user) {
        echo "ID: {$user['id']} - Nombre: {$user['name']} - Email: {$user['email']} - Rol: {$user['role']}\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
