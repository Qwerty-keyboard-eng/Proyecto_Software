<?php
class Rol {
    private $conn;
    private $table_name = "roles";

    public $id;
    public $name;        
    public $description; 
    
    public function __construct($db){
        $this->conn = $db;
    }

    public function leerTodo(){
        $query = "SELECT id, nombre, descripcion FROM " . $this->table_name . " ORDER BY nombre ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
}
?>