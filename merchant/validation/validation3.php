<?php  
  if(isset($_POST['add'])){

    $error = array();

    $extension = array('image/png', 'image/jpg', 'image/jpeg');
    $default_size = 2097152;

    if(empty(($_POST['pname']))){
       $error['pname_err'] = "Enter Product Name";
    }else{
        $pname = mysqli_real_escape_string($db, $_POST['pname']);
    }

    if(empty($_POST['description'])){
        $error['desc_err'] = "Enter Description of Asset";
    }else{
        $pdescription = mysqli_real_escape_string($db, $_POST['description']);
    }
    if(empty($_POST['category'])){
        $error['cat_err'] = "Select Asset Category";
    }else{
        $pcategory = mysqli_real_escape_string($db, $_POST['category']);
    }
    if(empty(($_POST['price']))){
        $error['price_err'] = "Enter the price of your product";
     }else{
         $pro_price = mysqli_real_escape_string($db, $_POST['price']);
     }
     if(empty(($_POST['stock']))){
        $error['stock_err'] = "Enter the amount of product in stock";
     }else{
         $pro_stock = mysqli_real_escape_string($db, $_POST['stock']);
     }
     if(empty($_POST['pdate'])){
        $error['date_err'] = "Select Asset Purchased Date";
    }else{
        $pdate = mysqli_real_escape_string($db, $_POST['pdate']);
    }

     if(!in_array($_FILES['upload']['type'], $extension)){
        $error['type_err'] = "This file is not accepted";
    }elseif($_FILES['upload']['size'] > $default_size){
        $error['size_err'] = "Image file is too large. Maximum allowed size is"  .$default_size;
    } else {

        $filename = str_replace(" ", "_", $_FILES['upload']['name']) ;

        $destination = "../product_images/" .$filename;

        if(!move_uploaded_file($_FILES['upload']['tmp_name'], $destination)) {
            $error['upload_err'] = "File Not Successfully Added";
        }
    }
    if(empty($error)){
        $insert = mysqli_query($db, "INSERT INTO product VALUES(NULL,
                                                             '".$pname."',
                                                             '".$pdescription."',
                                                             '".$pcategory."',
                                                             '".$pro_price."',
                                                             '".$pro_stock."',
                                                             '".$filename."',
                                                             '".$pdate."',
                                                             '".$mid."'
                                                             )")
        or die(mysqli_error($db));

        echo "<h2 style= \"color: green\">Product Successfully Added</h2>";
 
  }
}
