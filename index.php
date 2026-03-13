<?php 
// 1-match
$salom = "Salom, dunyo!";
$hello = "Salom, dunyo!";
match ($salom) {
    $hello => print("Salom, dunyo!"),
    default => print("Salom, kimdir!"),
};

?>