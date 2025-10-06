<?php

class User {
    private $conn;
    private $table_name = "usuarios";

    public $id;
    public $first_name;
    public $last_name;
    public $username; 
    public $email;
    public $role_id;
    public $role_name; 

    public function __construct($db){
        $this->conn = $db;
    }

    public function leerTodos(){
        $query = "SELECT 
                    u.id, u.nombre, u.apellido, u.nom_usuario, u.email, r.nombre as nombre_rol 
                  FROM " . $this->table_name . " u
                  LEFT JOIN roles r ON u.id_rol = r.id
                  ORDER BY u.apellido, u.nombre";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function alta(){
        $query = "INSERT INTO " . $this->table_name . " 
                  SET nombre=:nombre, apellido=:apellido, nom_usuario=:nom_usuario, email=:email, id_rol=:id_rol";

        $stmt = $this->conn->prepare($query);

        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->role_id = htmlspecialchars(strip_tags($this->role_id));

        $stmt->bindParam(":nombre", $this->first_name);
        $stmt->bindParam(":apellido", $this->last_name);
        $stmt->bindParam(":nom_usuario", $this->username);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":id_rol", $this->role_id);

       try {
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                return -1; 
            }
            return false;
        }

        return false;
    }
    

    public function leerUno(){
        $query = "SELECT 
                    u.id, u.nombre, u.apellido, u.nom_usuario, u.email, u.id_rol, r.nombre as nombre_rol
                  FROM " . $this->table_name . " u
                  LEFT JOIN roles r ON u.id_rol = r.id
                  WHERE u.id = ? LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->first_name = $row['nombre'];
            $this->last_name = $row['apellido'];
            $this->username = $row['nom_usuario'];
            $this->email = $row['email'];
            $this->role_id = $row['id_rol'];
            $this->role_name = $row['nombre_rol'];
            return true;
        }
        return false;
    }

    public function modificacion(){
        $query = "UPDATE " . $this->table_name . " 
                  SET nombre=:nombre, apellido=:apellido, nom_usuario=:nom_usuario, email=:email, id_rol=:id_rol
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->role_id = htmlspecialchars(strip_tags($this->role_id));
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        $stmt->bindParam(":nombre", $this->first_name);
        $stmt->bindParam(":apellido", $this->last_name);
        $stmt->bindParam(":nom_usuario", $this->username);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":id_rol", $this->role_id);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()){
            return true;
        }
        return false;
    }

    public function baja(){
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
 
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(1, $this->id);

        if($stmt->execute()){
            return true; 
        }
        return false;
    }
}
?>