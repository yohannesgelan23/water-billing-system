<?php
  // connection 
        include ('connect.php');
$conn = new mysqli('localhost', 'root', '','water_billing');

if (isset($_POST['register'])) {
            
            $fullname = $_POST['fullname'];
            $email=$_POST['email'];
            $address=$_POST['address'];
            $phone = $_POST['phone'];
            $meter_number =$_POST['meterNumber'];
            $password=$_POST['password'];
  
            $query="insert into customers (name,email,address,phone_number,meter_number,PASSWORD) VALUES ('$fullname', '$email','$address','$phone','$meter_number','$password')";
            if (mysqli_query($conn, $query)){
                header('location:success.php');
                           
                
            }
            else{
                echo "not register sucessfuly";   

                
            }
        }
        