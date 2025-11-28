<?php
include( 'function.php' );
include( 'config.php' );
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
<form method="post" enctype="multipart/form-data" >
  <label>Name</label>
  <input type="text" name="name" required>
  <br>
  <br>
  <label>Phone No </label>
  <input type="text" name="phoneno" required>
  <br>
  <br>
  <label>Email</label>
  <input type="text" name="email" required>
  <br>
  <br>
  <label>Gender</label>
  <select name="gender" required>
    <option value="male">Male</option>
    <option value="female">Female</option>
    <option value="other">Other</option>
  </select>
  <br>
  <br>
  <label>Address</label>
  <textarea type="text" name="address" required></textarea>
  <br>
  <br>
  <label>Photo</label>
  <input type="file" id="photo" name="photo"><br>
  <label>--- OR ---</label><br>
  <label>Photo URL</label>
  <input type="text" id="image_url" name="image_url">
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

  $photo1 = '';

  if (!empty($_FILES['photo']['name']))
  {
      $photo1 = uploadFile('photo', $name);
  }
  elseif (!empty($_POST['image_url']))
  {
      $imageUrl = $_POST['image_url'];
      $photo1 = uploadFile1($imageUrl, $name);
  }

  if (!empty($photo1)) {
    $insert = "INSERT INTO crudl (name, phoneno, email, gender, address, photo) VALUES('$name','$phoneno','$email','$gender','$address','$photo1') ";
  mysqli_query( $con, $insert );

  echo "<script type='text/javascript'>";
  echo "window.location='index.php'";
  echo "</script>";
  }
}
?>
</body>
</html>