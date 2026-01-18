<!-- <?php
$marks =5;
if($marks >=10){
    echo"pass";
}else if ($marks >= 2){
    echo"pass";
}else{
    echo"fail";
}
?> -->



<?php
$marks = 85;  // You can change this value to test different conditions


if ($marks >= 90) {
    echo "Grade: A+ (Outstanding)";
} elseif ($marks >= 80) {
    echo "Grade: A (Excellent)";
} elseif ($marks >= 70) {
    echo "Grade: B (Very Good)";
} elseif ($marks >= 60) {
    echo "Grade: C (Good)";
} elseif ($marks >= 50) {
    echo "Grade: D (Pass)";
} else {
    echo "Grade: F (Fail)";
}
?>
