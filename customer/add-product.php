<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
</head>
<style>
    *{
   margin: 0;
   padding: 0;
}

a{ 
    text-decoration: none;
}
ul {
    list-style-type: none;
}
.mini, .main{
    float: left;
}
.mini{
    border: 1px solid black;
    width: 20%;
    height: 600px;
 }
 .mini .mini1{
    width: 100%;
    border: 1px solid black;
 }
 .mini1 li{
    border-bottom: 1px solid black;
 }
 .mini1 li a{
    color: black;
    font-weight: bolder;
    font-size: 18px;
    display: block;
    padding: 10px 20px;
    height: 50px;
 }

 .mini1 li a:hover{
    background-color: black;
    color: #fff;
    text-decoration: underline;
 }
 .main{
    width: 79%; 
    border: 1px solid black;
    height: 650px;
 }

</style>
<body>
<section class="mini">
    <div class="mini1">
        <ul>
            <li><a href="add-product.php">Add Product</a></li>
            <li><a href="view-product.php">View Product</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
        </div>
    </section>
    <section class="main">
        <center><h3>Please fill the form to add product</h3></center>

     

        <form action="" method="post" enctype="multipart/form-data">
            <p>Product Name <input type="text" name="pname" value=""></p>
            <p>Product Description: <br><textarea name="description" id="" cols="35" rows="10"></textarea></p>
            <p>Product Category: <select name="category" id="">
                             <option value="">Select Category</option>
            <p>Price: <input type="number" name="price" value=""></p>
            <p>Stock: <input type="number" name="stock" value=""></p>
            <p>Product Image: <input type="file" name="upload"></p>
            <input type="submit" name="add" value="Add Product">
        </form>
    </section>
</body>
</html>
