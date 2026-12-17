<?php
    include_once 'config.php';
    
    $type = $_POST['type'] ?? ['r', 'k', 'm'][array_rand(['r', 'k', 'm'])];
    $ids  = $_POST['ids'] ?? '0';
    
    $q = "SELECT * FROM words_hu WHERE type = '$type' AND id NOT IN ($ids) AND deleted = 0 ORDER BY RAND() LIMIT 1";
    //echo $q;
    $result = $mysqli->query($q);
    $d = $result->fetch_array(MYSQLI_ASSOC);
    echo json_encode($d);
?>