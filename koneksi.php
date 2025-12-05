<?php 

 $server = "localhost";
 $user = "root";
 $password = " ";
 $nama_database = "hewan1";

 $koneksi = mysqli_connect("localhost","root","","hewan1");

 if ( !$koneksi){
      die("Gagal terhubung dengan database :" .mysqli_connect_error());
 }

?>