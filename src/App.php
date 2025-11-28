<?php

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/PQRSF.php';
require_once __DIR__ . '/Auth.php';

class App {
    private $userModel;
    private $pqrsfModel;

    public function __construct() {
        $this->userModel = new User();
        $this->pqrsfModel = new PQRSF();
    }

    public function run() {
        echo "Bienvenido al Sistema de Gestión de PQRSF (Consola)\n";
        
        while (true) {
            $this->showMenu();
            $choice = trim(fgets(STDIN));

            if (Auth::check()) {
                $this->handleLoggedInOptions($choice);
            } else {
                $this->handleGuestOptions($choice);
            }
        }
    }

    private function showMenu() {
        echo "\n------------------------------------------------\n";
        if (Auth::check()) {
            $user = Auth::user();
            echo "Usuario: " . $user['name'] . " (" . $user['role'] . ")\n";
            echo "1. Crear PQRSF\n";
            echo "2. Listar mis PQRSF (o todas si admin)\n";
            echo "3. Buscar PQRSF por ID\n";
            echo "4. Generar Reporte PDF (Simulado)\n";
            echo "5. Cerrar Sesión\n";
            echo "6. Salir\n";
        } else {
            echo "1. Iniciar Sesión\n";
            echo "2. Registrarse\n";
            echo "3. Generar Datos de Prueba (Seed)\n";
            echo "4. Salir\n";
        }
        echo "Seleccione una opción: ";
    }

    private function handleGuestOptions($choice) {
        switch ($choice) {
            case '1': $this->login(); break;
            case '2': $this->register(); break;
            case '3': $this->seed(); break;
            case '4': exit("Hasta luego!\n");
            default: echo "Opción inválida.\n";
        }
    }

    private function handleLoggedInOptions($choice) {
        switch ($choice) {
            case '1': $this->createPQRSF(); break;
            case '2': $this->listPQRSF(); break;
            case '3': $this->viewPQRSF(); break;
            case '4': $this->generatePDF(); break;
            case '5': Auth::logout(); echo "Sesión cerrada.\n"; break;
            case '6': exit("Hasta luego!\n");
            default: echo "Opción inválida.\n";
        }
    }

    private function login() {
        echo "Email: "; $email = trim(fgets(STDIN));
        echo "Password: "; $password = trim(fgets(STDIN));
        
        if (Auth::login($email, $password)) {
            echo "Login exitoso!\n";
        } else {
            echo "Credenciales incorrectas.\n";
        }
    }

    private function register() {
        echo "Nombre: "; $name = trim(fgets(STDIN));
        echo "Email: "; $email = trim(fgets(STDIN));
        echo "Password: "; $password = trim(fgets(STDIN));
        
        try {
            $this->userModel->create($name, $email, $password);
            echo "Usuario registrado correctamente. Ahora inicie sesión.\n";
        } catch (Exception $e) {
            echo "Error al registrar: " . $e->getMessage() . "\n";
        }
    }

    private function seed() {
        echo "Generando datos de prueba...\n";
        // Create Admin
        try {
            $this->userModel->create("Admin User", "admin@example.com", "password", "admin");
        } catch (Exception $e) {} // Ignore if exists

        // Create 10 Users
        for ($i = 1; $i <= 10; $i++) {
            try {
                $this->userModel->create("User $i", "user$i@example.com", "password", "user");
            } catch (Exception $e) {}
        }

        // Create 10 PQRSF
        $types = ['Petición', 'Queja', 'Reclamo', 'Sugerencia', 'Felicitación'];
        $priorities = ['Baja', 'Media', 'Alta', 'Crítica'];
        
        $users = $this->userModel->getAll();
        $admin = $users[0]; // Assuming first is admin

        for ($i = 1; $i <= 10; $i++) {
            $creator = $users[array_rand($users)]['id'];
            $data = [
                'type' => $types[array_rand($types)],
                'subject' => "PQRSF de prueba $i",
                'description' => "Descripción detallada de la solicitud número $i...",
                'priority' => $priorities[array_rand($priorities)],
                'category' => 'General',
                'due_date' => date('Y-m-d', strtotime("+$i days")),
                'created_by' => $creator,
                'assigned_to' => $admin['id'],
                'is_recurring' => rand(0, 1)
            ];
            $this->pqrsfModel->create($data);
        }
        echo "Datos generados exitosamente (10 usuarios, 10 PQRSF).\n";
    }

    private function createPQRSF() {
        echo "Tipo (Petición, Queja, Reclamo, Sugerencia, Felicitación): "; $type = trim(fgets(STDIN));
        echo "Asunto: "; $subject = trim(fgets(STDIN));
        echo "Descripción: "; $description = trim(fgets(STDIN));
        echo "Prioridad (Baja, Media, Alta, Crítica): "; $priority = trim(fgets(STDIN));
        echo "Categoría: "; $category = trim(fgets(STDIN));
        echo "Fecha Límite (YYYY-MM-DD): "; $due_date = trim(fgets(STDIN));

        // Simple validation
        if (strtotime($due_date) < time()) {
            echo "Error: La fecha límite debe ser posterior a hoy.\n";
            return;
        }

        $data = [
            'type' => $type,
            'subject' => $subject,
            'description' => $description,
            'priority' => $priority,
            'category' => $category,
            'due_date' => $due_date,
            'created_by' => Auth::id(),
            'assigned_to' => null, // Logic to assign could be added
            'is_recurring' => 0
        ];

        if ($this->pqrsfModel->create($data)) {
            echo "PQRSF creada exitosamente.\n";
            $this->simulateAIAnalysis($description);
            $this->simulateNotification("Email", "Su solicitud ha sido recibida.");
        } else {
            echo "Error al crear PQRSF.\n";
        }
    }

    private function listPQRSF() {
        echo "Filtrar por estado (dejar vacío para todos): "; $status = trim(fgets(STDIN));
        $filters = [];
        if ($status) $filters['status'] = $status;

        $items = $this->pqrsfModel->getAll($filters);
        
        echo "\nListado de PQRSF:\n";
        printf("%-5s %-20s %-15s %-10s %-15s\n", "ID", "Asunto", "Tipo", "Estado", "Creador");
        echo str_repeat("-", 70) . "\n";
        
        foreach ($items as $item) {
            printf("%-5d %-20s %-15s %-10s %-15s\n", 
                $item['id'], 
                substr($item['subject'], 0, 18), 
                $item['type'], 
                $item['status'], 
                $item['creator_name']
            );
        }
    }

    private function viewPQRSF() {
        echo "ID de la PQRSF: "; $id = trim(fgets(STDIN));
        $item = $this->pqrsfModel->getById($id);

        if (!$item) {
            echo "No encontrada.\n";
            return;
        }

        echo "\n--- Detalle PQRSF #$id ---\n";
        echo "Tipo: " . $item['type'] . "\n";
        echo "Asunto: " . $item['subject'] . "\n";
        echo "Descripción: " . $item['description'] . "\n";
        echo "Estado: " . $item['status'] . "\n";
        echo "Prioridad: " . $item['priority'] . "\n";
        echo "Creado por: " . $item['creator_name'] . "\n";
        echo "Asignado a: " . ($item['assigned_name'] ?? 'Sin asignar') . "\n";
        echo "Fecha Límite: " . $item['due_date'] . "\n";
        
        echo "\nOpciones: [1] Actualizar Estado [2] Eliminar [3] Volver: ";
        $opt = trim(fgets(STDIN));
        
        if ($opt == '1') {
            echo "Nuevo Estado (Pendiente, En Proceso, Resuelto, Cerrado): "; $newState = trim(fgets(STDIN));
            $this->pqrsfModel->update($id, ['status' => $newState]);
            echo "Estado actualizado.\n";
            $this->simulateNotification("WhatsApp", "El estado de su solicitud #$id cambió a $newState");
        } elseif ($opt == '2') {
            $this->pqrsfModel->delete($id);
            echo "PQRSF eliminada.\n";
        }
    }

    private function generatePDF() {
        echo "Generando PDF real...\n";
        
        // Get user's last PQRSF or ask for ID
        echo "Ingrese ID de PQRSF para reporte: ";
        $id = trim(fgets(STDIN));
        $item = $this->pqrsfModel->getById($id);

        if (!$item) {
            echo "PQRSF no encontrada.\n";
            return;
        }

        require_once __DIR__ . '/SimplePDF.php';
        $pdf = new SimplePDF();
        
        $content = SimplePDF::formatText("REPORTE DE PQRSF #$id");
        $content .= SimplePDF::formatText("--------------------------------");
        $content .= SimplePDF::formatText("Fecha: " . date('Y-m-d H:i:s'));
        $content .= SimplePDF::formatText("");
        $content .= SimplePDF::formatText("Asunto: " . $item['subject']);
        $content .= SimplePDF::formatText("Tipo: " . $item['type']);
        $content .= SimplePDF::formatText("Estado: " . $item['status']);
        $content .= SimplePDF::formatText("Prioridad: " . $item['priority']);
        $content .= SimplePDF::formatText("Solicitante: " . $item['creator_name']);
        $content .= SimplePDF::formatText("");
        $content .= SimplePDF::formatText("DESCRIPCION:");
        $content .= SimplePDF::formatText($item['description']);

        $pdf->addPage($content);
        
        $filename = "reporte_pqrsf_{$id}_" . date('YmdHis') . ".pdf";
        $pdf->save(__DIR__ . '/../' . $filename);
        
        echo "[PDF] Reporte generado exitosamente: $filename\n";
        echo "[Email] (Simulado) Enviando archivo a " . Auth::user()['email'] . "...\n";
    }

    private function simulateAIAnalysis($text) {
        echo "\n[IA] Analizando sentimiento...\n";
        // Simple mock logic
        $sentiment = (strpos(strtolower($text), 'mal') !== false || strpos(strtolower($text), 'pésimo') !== false) ? 'Negativo' : 'Positivo/Neutro';
        echo "[IA] Sentimiento detectado: $sentiment\n";
        echo "[IA] Clasificación sugerida: " . ($sentiment == 'Negativo' ? 'Prioridad Alta' : 'Prioridad Normal') . "\n";
    }

    private function simulateNotification($channel, $message) {
        echo "[$channel] Enviando mensaje: \"$message\"\n";
    }
}
