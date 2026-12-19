<?php 

if(isset($_POST["add_student"])){
    $name = $_POST["student_name"];
    $age = $_POST["student_age"];
    $mark = $_POST["student_mark"];

    if($mark >= 80){
        $grade = "A";
    }elseif($mark >= 60){
        $grade = "B";
    }elseif($mark >= 40){
        $grade = "C";
    }else{
        $grade = "D";
    }

    $conn->query("INSERT INTO student_management(name , age, mark, grade) VALUES ('$name', $age, $mark, '$grade')");
    header("location:index.php");
};
?>