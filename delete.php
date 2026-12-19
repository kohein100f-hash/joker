<?php 
    include 'database/database.php';
?>

<?php
    $id = filter_input(
        INPUT_GET, 
        'id', 
        FILTER_VALIDATE_INT
        );
    
    if ($id === false || $id === null || $id <= 0) {
        exit("Invalid ID");
    }

    $sql = $conn->prepare("DELETE FROM student_management WHERE id=?");

    $sql->bind_param("i", $id);

    $sql->execute();

    header("location:index.php");

?>

