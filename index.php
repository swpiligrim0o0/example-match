<?php 
// 1-match
$salom = "Salom, dunyo!";
$hello = "Salom, dunyo!";
match ($salom) {
    $hello => print("Salom, dunyo!"),
    default => print("Salom, kimdir!"),
};
// 2-match
$son = 5;
$son1 = 5.0;
match ($son) {
    $son1 => print("Sonlar teng! va turi ham teng!"),
    default => print("Sonlar teng emas! yoki turi teng emas!"),
};
// 3-match
$bolen = true;
$bolen1 = "true";
match ($bolen) {
    $bolen1 => print("Bu boolean tipidagi o'zgaruvchi!"),
    default => print("Bu boolean tipidagi o'zgaruvchi emas!"),
};
?>