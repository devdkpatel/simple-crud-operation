<?php
include( 'function.php' );
include( 'config.php' );
$id = $_GET[ 'id' ];
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title> Registration Form</title>
</head>

<body>
<h1>Registration Form</h1>
<a href="index.php">List </a><br>
<?php
$select = mysqli_query( $con, "SELECT * FROM crudl WHERE id='$id'" );

while ( $row = mysqli_fetch_array( $select ) ) {
  ?>
<form method="post" enctype="multipart/form-data" >
  <label>Name</label>
  <input type="text" name="name" value="<?php echo $row['name']; ?>" >
  <br>
  <br>
  <label>Phone No </label>
  <input type="text" name="phoneno" value="<?php echo $row['phoneno']; ?>" >
  <br>
  <br>
  <label>Email</label>
  <input type="text" name="email" value="<?php echo $row['email']; ?>" >
  <br>
  <br>
  <label>Gender</label>
  <select name="gender" >
    <option value="<?php echo $row['gender']; ?>"><?php echo $row['gender']; ?></option>
    <option value="male">Male</option>
    <option value="female">Female</option>
    <option value="other">Other</option>
  </select>
  <br>
  <br>
  <label>Address</label>
  <textarea type="text" name="address" ><?php echo $row['address']; ?></textarea>
  <br>
  <br>
  <label>Photo</label>
  <input type="file" id="photo" name="photo"><br>
  <label>--- OR ---</label><br>
  <label>Photo URL</label>
  <input type="text" id="image_url" name="image_url"><br>
  <img src="<?php echo $row['photo']; ?>" style="width:100px; height:100px;">
  <br>
  <br>
  <input type="submit" name="submit" value="submit">
</form>
<?php
if ( isset( $_POST[ 'submit' ] ) ) {

  $name = $_POST[ 'name' ];
  $phoneno = $_POST[ 'phoneno' ];
  $email = $_POST[ 'email' ];
  $gender = $_POST[ 'gender' ];
  $address = $_POST[ 'address' ];
  $photo1 = $_FILES[ 'photo' ][ 'name' ];
  $image_url = $_POST[ 'image_url' ];

  if ( $photo1 != NULL && $image_url != NULL ) {
    $checkphoto = mysqli_query( $con, "select * from crudl where id = '$id'" );
    $row1 = mysqli_fetch_array( $checkphoto );

    unlink( $row1[ 'photo' ] );

  $photo2 = '';

  if (!empty($_FILES['photo']['name']))
  {
      $photo2 = uploadFile('photo', $name);
  }
  elseif (!empty($_POST['image_url']))
  {
      $imageUrl = $_POST['image_url'];
      $photo2 = uploadFile1($imageUrl, $name);
  }

    $photoupdate = "UPDATE crudl SET photo='$photo2' WHERE id = '$id'";
    mysqli_query( $con, $photoupdate );
  }


  $update = "UPDATE crudl SET name = '$name', phoneno = '$phoneno', email = '$email', gender = '$gender', address = '$address' WHERE id = '$id'";
  mysqli_query( $con, $update );
    
  echo "<script type='text/javascript'>";
  //echo "window.location='index.php'";
  echo "</script>";
    
}
}
?>
</body>
</html>