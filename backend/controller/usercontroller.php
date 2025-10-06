<?php
// En backend/controller/usercontroller.php (Línea 3)
include_once '../db/database.php';
//                   ^ Sube a backend/ y luego entra a db/
include_once '../models/user.php'; 
include_once '../models/rol.php';


class UserController {

    private $db;
    private $user;
    private $role;
    public $message = '';

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
        $this->role = new Rol($this->db);
    }

    public function listarUsuarios() {
        $stmt = $this->user->leerTodos();
        include '../../front/user_list.php'; 
    }
    
    public function mostrarFormularioUsuario($id = null) {
        $roles_stmt = $this->role->leerTodo(); 
        $user_data = null;
        if ($id) {
            $this->user->id = $id;
            if ($this->user->leerUno()) {
                $user_data = $this->user;
            } else {
                $this->message = "Error: Usuario no encontrado para edición.";
                $this->listarUsuarios();
                return;
            }
        }

        include '../../front/user_form.php'; 
    }
    
    public function guardarUsuario() {
        $this->user->id = isset($_POST['id']) && $_POST['id'] != '' ? $_POST['id'] : null;
        $this->user->first_name = $_POST['nombre'] ?? '';
        $this->user->last_name = $_POST['apellido'] ?? '';
        $this->user->username = $_POST['nom_usuario'] ?? '';
        $this->user->email = $_POST['email'] ?? '';
        $this->user->role_id = $_POST['id_rol'] ?? null;
        
        if (empty($this->user->first_name) || empty($this->user->email) || empty($this->user->role_id)) {
            $this->message = "Error: Nombre, Email y Rol son obligatorios.";
            $this->mostrarFormularioUsuario($this->user->id); 
            return;
        }

        if ($this->user->id) {
            if ($this->user->modificacion()) {
                $this->message = "Éxito: El usuario fue actualizado correctamente.";
            } else {
                $this->message = "Error al actualizar el usuario. Verifique unicidad de Email/Usuario.";
            }
        } else {
            $result = $this->user->alta();
            
            if ($result === true) {
                $this->message = "Éxito: Nuevo usuario creado correctamente.";
            } elseif ($result === -1) {
                $this->message = "Error: El Email o Nombre de Usuario ya existen en el sistema. Elija otro.";
                $this->mostrarFormularioUsuario(null); 
                return;
            } else {
                $this->message = "Error: No se pudo crear el usuario por un error desconocido de la DB.";
            }
        }

        $this->listarUsuarios();
    }

    public function darDeBaja($id) {
        $this->user->id = $id;
        
        if ($this->user->baja()) {
            $this->message = "Éxito: Usuario eliminado correctamente.";
        } else {
            $this->message = "Error: No se pudo eliminar el usuario.";
        }
        $this->listarUsuarios();
    }

    // En usercontroller.php, dentro de class UserController { ... }

public function debug_test() {
    $message = '';
    // Test de Conexión
    if ($this->db) {
        $message .= "✅ Conexión a la DB establecida.<br>";
    } else {
        $message .= "❌ ERROR: No se pudo establecer la conexión a la DB.<br>";
    }
    
    // Test de Modelos
    if ($this->user instanceof User) {
        $message .= "✅ Modelo User instanciado correctamente.<br>";
    } else {
        $message .= "❌ ERROR: Modelo User NO instanciado.<br>";
    }
    
    if ($this->role instanceof rol) {
        $message .= "✅ Modelo rol instanciado correctamente.<br>";
    } else {
        $message .= "❌ ERROR: Modelo rol NO instanciado.<br>";
    }
    
    echo "<h1>Resultado del Test de Debug</h1>" . $message;
}
}
?>