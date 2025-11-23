<?php
if (isset($_POST['choi1']) && $_POST['choi1'] == 1) {
    header("Location: defaite.html");
}
else if (isset($_POST['choi2']) && $_POST['choi2'] == 1) {
    header("Location: victoire.html");
} 
else if (isset($_POST['choi3']) && $_POST['choi3'] == 1) {
    header("Location: victoire2.html");
}
?>