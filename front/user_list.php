<?php 

include 'includes/header.php'; 

echo "<h2>Listado de Usuarios</h2>";

if ($stmt->rowCount() > 0) {
    echo "<table>";
    echo "<thead>";
    echo "<tr><th>ID</th><th>Nombre Completo</th><th>Nombre de Usuario (Nikname)</th><th>Email</th><th>Rol</th><th>Acciones</th></tr>";
    echo "</thead>";
    echo "<tbody>";
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        extract($row); 

        echo "<tr>";
            echo "<td>{$id}</td>";
            echo "<td>{$apellido}, {$nombre}</td>";
            echo "<td>{$nom_usuario}</td>";
            echo "<td>{$email}</td>";
            echo "<td>{$nombre_rol}</td>"; 
            echo "<td>";
                echo "<a href='index.php?action=edit&id={$id}'>Editar</a>";
                echo " | <a href='index.php?action=delete&id={$id}' onclick='return confirm(\"¿Estás seguro de que quieres eliminar al usuario {$nom_usuario}?\")'>Eliminar</a>";
            echo "</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
} else {
    echo "<p>Actualmente no hay usuarios registrados en el sistema.</p>";
}

include 'includes/footer.php'; 
?>