<?php
include( 'function.php' );
include( 'config.php' );
$id = $_GET[ 'id' ];

$checkphoto = mysqli_query( $con, "select * from crudl where id = '$id'" );
$row1 = mysqli_fetch_array( $checkphoto );

unlink( $row1[ 'photo' ] );

$delete = mysqli_query( $con, "DELETE FROM crudl  where id = '$id' " );

echo "<script type='text/javascript'>";
echo "window.location='index.php'";
echo "</script>";


?>
