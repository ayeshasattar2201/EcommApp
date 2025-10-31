<?php

include 'conn.php';
session_start();

if(isset($_POST['checkout'])){

    $name =  $_POST['c_name'];
    $email = $_POST['c_email'];
    $contact = $_POST['c_contact'];
    $address = $_POST['c_address'];


$query = "INSERT INTO ordermanager (c_name , c_email, c_contact , c_address) VALUES ('$name' , '$email' , '$contact' , '$address')";

$runn =  mysqli_query($conn , $query);
if($runn){

    $order_id = mysqli_insert_id($conn);
        // echo $order_id;

        $query2 = "INSERT INTO orderdetails(order_id, Item_name, price, quantity) VALUES (?,?,?,?)";

        $stmt =   mysqli_prepare($conn , $query2);
        if($stmt){                  

        
            mysqli_stmt_bind_param($stmt , "isii" , $order_id , $Item_name , $price , $quantity);

            foreach($_SESSION['cart'] as $key => $value){

                                    $Item_name = $value['productName'];
                                    $price = $value['productPrice'];
                                    $quantity = $value['productQuantity'];
                                    mysqli_stmt_execute($stmt);
                                }
        
        unset($_SESSION['cart']);
                        echo
                        "<script>
                            alert('Order Received!');
                            window.location.href='products.php';
                        </script>";
                }
                else{
        
                    echo
                    "<script>
                        alert('SQL Query Prepare Error');
                        window.location.href='cart.php';
                    </script>";
                }
            }
            else{
        
                echo
                "<script>
                    alert('Error');
                    window.location.href='cart.php';
                </script>";
            }
        }


?>



