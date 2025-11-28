<?php
include( 'function.php' );
include( 'config.php' );
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Crudl</title>
</head>

<body>
<h1>Hello Admin</h1>
<a href="registration.php">Register </a><br>
<table border="1">
  <tr>
    <td>Name</td>
    <td>Phone No</td>
    <td>Email</td>
    <td>Gender</td>
    <td>Address</td>
    <td>Photo</td>
    <td>Action</td>
  </tr>
  <?php
  $select = mysqli_query( $con, "SELECT * FROM crudl ORDER BY id" );

  while ( $row = mysqli_fetch_array( $select ) ) {
    ?>
  <tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['phoneno']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['gender']; ?></td>
    <td><?php echo $row['address']; ?></td>
    <td><img src="<?php echo $row['photo']; ?>" style="width:100px; height:100px;"></td>
    <td><a href="edit.php?id=<?php echo $row['id']; ?>" >Edit</a> <a href="delete.php?id=<?php echo $row['id']; ?>" >Delete</a></td>
  </tr>
  <?php
  }
  ?>
</table>
</body>
</html>