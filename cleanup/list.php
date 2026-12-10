<?php
$list=["milk","bread","eggs"];
array_push($list,"rice");
echo in_array ("eggs" ,$list) ? "yes":"no";
echo"<br>";
echo count($list );
echo"<br>";
echo implode(",",$list);
?>