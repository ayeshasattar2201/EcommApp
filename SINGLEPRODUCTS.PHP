


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  </head>
  <body>

<!-- Single Product  -->
  <?php
  
  include 'conn.php';

  $id = $_GET['id'];

  $query = "select * from products where p_id =   $id ";

  $runn = mysqli_query($conn , $query);

  $row = mysqli_fetch_array($runn);
  
  ?>

  <div class="container">
    <h1>Single Product</h1>


    <div class="row">

    <div class="col-8">

    <img src="<?php echo "img/".$row['p_image']?>" width="500" height="450" alt="">
    </div>
    <div class="col-4">

    <h1><?php echo  $row['p_name'] ?></h1>
    <h3><?php echo $row['p_price']?></h3>

    <form action="addtocart.php" method="POST">

    <input type="number" name="quantity" placeholder='enter quantity'>
    <input type="text" name="pname" readonly value="<?php echo  $row['p_name'] ?>">
    <input type="text" name="pprice" readonly value="<?php echo  $row['p_price'] ?>">
    <input type="text" name="pimg" readonly value="<?php echo  $row['p_image'] ?>">

    <br>
    <input type="submit" value="Add to cart" name="submit">
    </form>
    </div>
</div>
    
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </body>
</html>