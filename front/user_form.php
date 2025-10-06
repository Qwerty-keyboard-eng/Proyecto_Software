<?php 
$is_editing = isset($user_data) && $user_data !== null;
$title = $is_editing ? "Editar Usuario: " . htmlspecialchars($user_data->first_name . " " . $user_data->last_name) : "Crear Usuario";
$action_text = $is_editing ? "Guardar Cambios" : "Crear Usuario";

include 'includes/header.php'; 
?>

<h2><?php echo $title; ?></h2>

<form action="index.php?action=<?php echo $is_editing ? 'edit' : 'create'; ?>" method="POST">
    
    <?php if ($is_editing): ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($user_data->id); ?>">
    <?php endif; ?>

    <table style="width:100%; max-width: 500px;">
        <tr>
            <td><label for="nombre">Nombre:</label></td>
            <td>
                <input type="text" id="nombre" name="nombre" 
                    value="<?php echo $is_editing ? htmlspecialchars($user_data->first_name) : ''; ?>" 
                    required>
            </td>
        </tr>

        <tr>
            <td><label for="apellido">Apellido:</label></td>
            <td>
                <input type="text" id="apellido" name="apellido" 
                    value="<?php echo $is_editing ? htmlspecialchars($user_data->last_name) : ''; ?>" 
                    required>
            </td>
        </tr>

        <tr>
            <td><label for="nom_usuario">Nombre de Usuario (Nikname):</label></td>
            <td>
                <input type="text" id="nom_usuario" name="nom_usuario" 
                    value="<?php echo $is_editing ? htmlspecialchars($user_data->username) : ''; ?>" 
                    required>
            </td>
        </tr>

        <tr>
            <td><label for="email">Email:</label></td>
            <td>
                <input type="email" id="email" name="email" 
                    value="<?php echo $is_editing ? htmlspecialchars($user_data->email) : ''; ?>" 
                    required>
            </td>
        </tr>

        <tr>
            <td><label for="id_rol">Rol:</label></td>
            <td>
                <select id="id_rol" name="id_rol" required>
                    <option value="">-- Seleccione un Rol --</option>
                    <?php 
                    while ($row = $roles_stmt->fetch(PDO::FETCH_ASSOC)): 
                        extract($row);
                        $selected = '';
                        
                        if ($is_editing && $id == $user_data->role_id) {
                            $selected = 'selected';
                        }
                    ?>
                        <option value="<?php echo htmlspecialchars($id); ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($name); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </td>
        </tr>
        
        <tr>
            <td colspan="2" style="text-align: right; padding-top: 20px;">
                <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; cursor: pointer;">
                    <?php echo $action_text; ?>
                </button>
                <a href="index.php?action=list" style="margin-left: 10px; text-decoration: none;">Cancelar</a>
            </td>
        </tr>
    </table>
</form>

<?php include 'includes/footer.php'; ?>