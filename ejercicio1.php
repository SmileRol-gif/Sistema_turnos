<?php
    echo "Bienvenidos a php <br>";
?>
<form action="ejercicio2.php">
    <select name="listado">
        <option value="1">Sistemas</option>
        <option value="2">Industrial</option>
    </select>
</form>

<form action="ejercicio2.php">
    <select name="listado">
        <?php for($i=1;$i<=10;$i++){ ?>
        <option value="<?php echo $i ?>">Sistemas <?php echo $i;?></option>
         <?php } ?>
    </select>
</form>
