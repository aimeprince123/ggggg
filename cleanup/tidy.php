<?php
$t="the quik brown fox";
$t=ucwords(str_replace("quik","slow",$t));
echo $t;
echo substr($t,0,8);
?>