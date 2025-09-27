<?php
  // connection 
        include ('connect.php');
$conn = new mysqli('localhost', 'root', '','water_billing');

if (isset($_POST['customer login'])) {
            
        
            $email=$_POST['email'];
            $password=$_POST['password'];
  
            $sql = "SELECT * FROM customers WHERE email='$email' AND password='$password' LIMIT 1";
    $result = $conn->query($sql);
            if ($result && $result->num_rows == 1) {
                  $_SESSION['customer login'] = $username;
                header('location:customer_dashboard.php');
                        exit(); 
            }
            else{
                echo "Invalid email or password";   

                
            }
        }
