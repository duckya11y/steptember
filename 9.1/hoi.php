<?php

include "connectie.php";
include "sessie.php";
include "gebruiker.php";
include "stapjes.php";

$zoekertje = false;





$sessie = Sessie::vindActieveSessie();
if ($sessie == null) {
    header("location: index.php");
    exit;
}
$user_id = $sessie->userId;


$gebruikertje = Gebruiker::zoekIdeeeee($user_id);









if ($gebruikertje == null) {
    $zoekertje = false;
} else {


    $zoekertje =  true;
}




?>



<!doctype html>
<html lang="en">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<div class="container">
    <div class="row">
        <?php if ($zoekertje == false):  ?>
            <div class="col text-center">
                <h1>gebruiker niet gevonden</h1>
                <a href="index.php"> klik hier om terug te gaan</a>
            </div>
        <?php elseif ($zoekertje == true): ?>
            <div class="col text-center">
                <h1>hoi <?php echo $gebruikertje->name; ?></h1>
                <div class="row align-items-center">

                    <div class="col align-self-center">
                        <br>
                        <h1 style="text-align: center;">Jou Stappen zijn:</h1>
                    </div>

                </div>
            </div>
        <?php else : ?>
            <div class="col text-center">
                <h1>gebruiker niet gevonden</h1>
                <a href="index.php"> klik hier om terug te gaan</a>
            </div>

        <?php endif; ?>



        <table class="table">
            <tr>
                <td><strong>Gebruiker ID</strong>
                <td><strong>Stap ID</strong>
                <td><strong>Dag</strong>
                <td><strong>Totaal stappen</strong>


            </tr>
            <?php $stappen = LangzameManierVanBewegen::stapjes($user_id);
            foreach ($stappen as $stap) {
                echo "</tr>";
                echo "<td>" . $stap->userId . "</td>";  
                echo "<td>" .  $stap->id . "</td>";
                echo "<td>" . $stap->dag . "</td>";
                echo "<td>" . $stap->totaal . "</td>";
                echo "</tr>";
            }

            ?>

        </table>





    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

</html>