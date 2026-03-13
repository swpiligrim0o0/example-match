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
// 4-match
$misol = [1, 2, 3];
$misol1 = [1, 2, 4];
$misol2 = [1, 2, 3];
match ($misol) {
    $misol1 => print("Bu misollar teng emas!"),
    $misol2 => print("Bu misollar teng!"),
    default => print("Bu misollar teng emas!"),
};
// 5-match
$matn0 = "Python va C++ dasturlash tillari";
$matn1 = "Python va PHP dasturlash tillari";
match ($matn0) {
    $matn1 => print("Matnlar teng!"),
    default => print("Matnlar teng emas!"),
}
?>