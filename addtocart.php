<?php
session_start();
// session_destroy();
if(isset($_POST['submit'])){

  $pname =  $_POST['pname'];
   $pprice =  $_POST['pprice'];
   $pquantity =  $_POST['quantity'];
   $pimage = $_POST['pimg'];

if(isset($_SESSION['cart'])){


  $myitems  = array_column($_SESSION['cart'] , 'productName');
  if(in_array($pname , $myitems))
  {
    echo "<script>alert('Item already added!');
    window.location.href='products.php';
    </script>";
  }
  else{
    $count = count($_SESSION['cart']);
    $_SESSION['cart'][$count] = array('productName' => $pname , 'productPrice' => $pprice , 'productQuantity' => $pquantity , 'ProductImg' => $pimage);
    // print_r($_SESSION['cart']);

    echo "<script>alert('Item added!');
    window.location.href='products.php';
    </script>";

  }
}

else{

$_SESSION['cart'][0] =  array('productName' => $pname , 'productPrice' => $pprice , 'productQuantity' => $pquantity , 'ProductImg' => $pimage);
// print_r($_SESSION['cart']);

echo "<script>alert('Item added!');
window.location.href='products.php';
</script>";
}
    
}




if(isset($_POST['remove_item'])){


  $pname = $_POST['product_name'];
  foreach($_SESSION['cart'] as $key => $value){

if($value['productName'] == $pname ){

  unset($_SESSION['cart'][$key]);
  $_SESSION['cart'] = array_values($_SESSION['cart']);

  echo "
  <script>
  alert('product removed!');
      window.location.href='mycart.php';
      </script>
  ";
}

  }

  
}





if(isset($_POST['Mod_quantity'])){


 $pname =  $_POST['product_name'];

 foreach($_SESSION['cart'] as $key => $value){

   if($value['productName'] == $pname){

    $_SESSION['cart'][$key]['productQuantity'] = $_POST['Mod_quantity'];

    echo "
    
    <script>window.location.href = 'mycart.php'</script>
    ";
   }
 }

}











if(isset($_POST['Mod_quantity'])){

  $pname =  $_POST['product_name'];

  foreach($_SESSION['cart'] as $key => $value){
    // print_r($key);
    if($value['productName'] == $pname){
      $_SESSION['cart'][$key]['productQuantity'] = $_POST['Mod_quantity'];

    // after deletion to rearrange array indexing
    

    echo "
    <script>
        window.location.href='cart.php';
        </script>
    ";
    }
  }
 }












?>