<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <title>Document</title>
</head>
<body>
<div class="container">
<h1>Cart</h1>

<div class="row">

<div class="col-9">

<table class="table">
    <thead>
        <tr>
            <td>S No</td>
            <td>Item Name</td>
            <td>Price</td>
            <td>Quantity</td>
            <td>Image</td>
            <td>Total</td>
            <td>Action</td>
        </tr>
    </thead>

<?php

if(isset($_SESSION['cart'])){

    foreach($_SESSION['cart'] as  $key => $value){

        $sr = $key +1;

 echo "
        <tr>
        <td>$sr</td>
        <td>$value[productName]</td>
        <td>$value[productPrice]</td>
        <td> 
        <form action='addtocart.php' method='POST'>
        <input type='number' class='quantity' onchange='this.form.submit' name='Mod_quantity' value='$value[productQuantity]'>
        <input type='hidden'  name='product_name' value='$value[productName]'>
        <input type='hidden'class='price' name='product_price' value='$value[productPrice]'>

        
        </form>
        </td>
        <td><img src='img/$value[ProductImg]' width='50' height='50'></td>
        <td class='total'></td>
        <td>
        
        <form action='addtocart.php' method='POST'>
        <input type='hidden' name= 'product_name' value='$value[productName]'>
        <button name='remove_item' class='btn btn-danger '>Remove</button>
        </form>
        
        
        </td>
        </tr>
 
 ";
    }
}
// <form action='insertcart.php' method='POST'>

//             <input class='text-center quantity' name='Mod_quantity' onchange='this.form.submit' type='number' value='$value[productQuantity]' Min='1' Max=''>
//             <input type='hidden' name='product_name' value='$value[productName]'>

//             </form>


?>


</table>
</div>

<div class="col-3 border p-2" >
<h1>Grand Total:</h1>
<h3 id="grandtotal"></h3>
<form action="checkout.php" method="POST">
    <input class='form-control my-2' type="text" name='c_name' placeholder='Enter Name...'>
    <input class='form-control my-2' type="number" name='c_contact' placeholder='Enter Contact number...'>
    <input class='form-control my-2' type="email" name='c_email' placeholder='Enter Email...'>
    <input class='form-control my-2' type="text" name='c_address' placeholder='Enter Address...'>
    <button class="btn btn-primary my-2" name="checkout">Checkout</button>



</form>
</div>
</div>


</div>

<script>



var gt = 0;
            var iprice = document.getElementsByClassName('price');
            var iquantity = document.getElementsByClassName('quantity');
            var itotal = document.getElementsByClassName('total');
            var grandTotal = document.getElementById('grandtotal');

            function subtotal(){
                gt = 0;
                for(i=0; i<iprice.length; i++){
                    itotal[i].innerHTML = (iprice[i].value)*(iquantity[i].value);
                    gt = gt + (iprice[i].value)*(iquantity[i].value);
                }
                grandTotal.innerHTML = gt;
            }

            subtotal();
</script>







<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

</body>
</html>