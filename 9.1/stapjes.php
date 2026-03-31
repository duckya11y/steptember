<?php



class LangzameManierVanBewegen
{
    public string $id;
    public string $userId;
    public string $dag;
    public string $totaal;




    public static function stapjes($user_id)
    {

        include "connectie.php";




        $query = "SELECT * FROM `steps` WHERE step_user_id = $user_id";


        $resultaat = $conn->query($query);

        $stappen = [];
        if ($resultaat->num_rows > 0) {
            while ($rij = $resultaat->fetch_assoc()) {

                $stap = new LangzameManierVanBewegen();

                $stap->id = $rij["step_id"];
                $stap->userId = $rij["step_user_id"];
                $stap->dag = $rij["step_date"];
                $stap->totaal = $rij["step_total"];

                $stappen[] = $stap;
            }
            $conn->close();
            return $stappen;
        }


    }
}
