<?php
     $sever = "localhost";
    $user = "root";
    $pass = "";
    $data = "duan";

    $ketnoi = new mysqli($sever, $user, $pass, $data);

    if($ketnoi){
        mysqli_query($ketnoi, "SET NAMES 'utf8' ");
        // echo " thành công <br>";
    }else{
        echo " thất bại";
    }


?>