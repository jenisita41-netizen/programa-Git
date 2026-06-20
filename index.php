<?php

include 'db.php';
$result = $conn->query("SELECT * FROM users");

?>


<!DOCTYPE html>

<html>
    <head>
        <title>formulario</title>
        <link rel="stylesheet"href="style.css"> 
    </head>
    <body>
        <div class="container">
            <h2>Formulario</h2>
        
         <form action="insert.php" method="POST">  
            
    

            <input
                type="text"
                name="name"
                placeholder="ingresar nombre"
                required
                >
            <input 
            type="email"
            name="email"
            placeholder="ingresar correo"
            required
            >
            <button tipe="submit">
            agregar usuario
</button>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>correo</th>
        <th>Opcion</th>
</tr>
<?php

while($row = $result->fetch_assoc()){
    ?>

    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>

    <a
    href="delete.php?id=<?= $row['id'] ?>"
    onclick="return confirm('desea eliminar este usuario?')"
    >
    eliminar
   </a>


</tr>
<?php } ?>
</table>
</div>
</body>
</html>  
