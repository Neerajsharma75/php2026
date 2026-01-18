<!-- <?php
$day = 3;

switch ($day) {
    case 1:
        echo "Monday";
        break;
    case 2:
        echo "Tuesday";
        break;
    case 3:
        echo "Wednesday";
        break;
    case 4:
        echo "Thursday";
        break;


}
?> -->


<?php
$dayNumber = 3;  

switch ($dayNumber) {
    case 1:
    case 2:
        echo "Weekday: Monday or Tuesday - Work Day";
        break;
    case 3:
    case 4:
        echo "Midweek: Wednesday or Thursday - Busy Day";
        break;
    case 5:
        echo "Friday - Weekend Eve!";
        break;
    case 6:
    case 7:
        echo "Weekend: Saturday or Sunday - Rest Day";
        break;
    default:
        echo "Invalid day number. Please enter 1-7.";
        break;
}
?>