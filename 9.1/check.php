<!DOCTYPE html>
<table>
    <tr>
        <td><strong>id</strong>
        <td><strong>userID</strong>
        <td><strong>sleutel</strong>
    </tr>

<?php

include "sessie.php";


$sessie = Sessie::vindActieveSessie();
    echo "<tr>";
    echo "<td>" . $sessie->id . "</td>";
    echo "<td>" . $sessie->userId . "</td>";
    echo "<td>" . $sessie->key . "</td>";
    echo "</tr>";




?>

</table>