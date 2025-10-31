
     <?php
              session_start();
              // session_destroy();
              include 'conn.php';

                if(isset($_POST['submit'])){
                                     
                    $Pname = $_POST['pname'];
                    $Pprice = $_POST['pprice'];
                    $Pquatity = $_POST['quantity'];

                    if(isset($_SESSION['cart'])){

                      $myitems  = array_column($_SESSION['cart'] , 'productName');
                      if(in_array($Pname , $myitems))
                      {
                        echo "<script>alert('Item already added!');
                        window.location.href='products.php';
                        </script>";
                      }
                      else{
                      $count =  count($_SESSION['cart']);
                      $_SESSION['cart'][$count]= array('productName' => $Pname,
                                                  'productPrice' => $Pprice,
                                                  'productQuantity' => $Pquatity);
                                                  echo "<script>alert('Item added!');
                                                  window.location.href='products.php';
                                                  </script>";
                        // print_r($_SESSION['cart']);
                      }
                    }else{

                    $_SESSION['cart'][0] = array('productName' => $Pname,
                                                'productPrice' => $Pprice,
                                                'productQuantity' => $Pquatity);
                                                echo "<script>alert('Item added!');
                                                window.location.href='products.php';
                                                </script>";
                    // print_r($_SESSION['cart']);
                    }

                    // $_SESSION['id'] = $id;
                    // $_SESSION['quantity'] =  $_POST['quantity'];
                    // $_SESSION['pname'] = $_POST['pname'];
                    // $_SESSION['pprice'] = $_POST['pprice'];
                    
                // header('location:cart.php');
                         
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