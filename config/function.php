<?php

function getCount($conn,$table){

$sql = "SELECT COUNT(*) total FROM $table";

$result = mysqli_query($conn,$sql);

return mysqli_fetch_assoc($result)['total'];

}