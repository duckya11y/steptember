<?php

class Gebruiker
{

    public string $id;
    public string $name;
    public string $password;
    public string $firstName;
    public string $lastName;

    public string $step_id;
    public string $step_user_id;
    public string $step_date;
    public string $step_total;


    
    


    public static function findByUsernameAndPassword($username, $password)
    {
        include "connectie.php";
        



        $username = mysqli_real_escape_string($conn, $username);
        $password = mysqli_real_escape_string($conn, $password);
        
        

        $query = "SELECT * FROM users WHERE user_username = '$username' AND user_password = '$password'";
        $resultaat = $conn->query($query);

        $gebruikertje = null;
        if ($resultaat->num_rows > 0) {
            $rij = $resultaat->fetch_assoc();
            

            $gebruikertje = new Gebruiker;
            $gebruikertje->id = $rij["user_id"];
            $gebruikertje->name = $rij["user_username"];
            $gebruikertje->password = $rij["user_password"];
            $gebruikertje->firstName = $rij["user_firstname"];
            $gebruikertje->lastName = $rij["user_lastname"];
            
    
        }
        $conn->close();
        return $gebruikertje;
    }


    public static function zoekIdeeeee($user_id)
    {
        include "connectie.php";
        



        $user_id = mysqli_real_escape_string($conn, $user_id);

        
        

        $query = "SELECT * FROM users WHERE user_id = '$user_id' ";
        $resultaat = $conn->query($query);

        $gebruikertje = null;
        if ($resultaat->num_rows > 0) {
            $rij = $resultaat->fetch_assoc();
            

            $gebruikertje = new Gebruiker;
            $gebruikertje->id = $rij["user_id"];
            $gebruikertje->name = $rij["user_username"];
            $gebruikertje->password = $rij["user_password"];
            $gebruikertje->firstName = $rij["user_firstname"];
            $gebruikertje->lastName = $rij["user_lastname"];
            
            
    
        }
        $conn->close();
        return $gebruikertje; 
    }



    public static function findUserStepsInfo($user_id)
    {

        include "connectie.php";


        $query="SELECT * FROM steps WHERE";




    }
    



}
