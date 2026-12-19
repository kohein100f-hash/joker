<?php 
    include('database/database.php');
?>

<?php
    $id = $_GET['id'];    
    $sql = $conn->query("SELECT * FROM student_management WHERE id=$id");
    $data = $sql->fetch_assoc();
?>

<?php 

if(isset($_POST["submit"])){
    $name = $_POST["name"];
    $age = $_POST["age"];
    $mark = $_POST["mark"];

    if($mark >= 80){
        $grade = "A";
    }elseif($mark >= 60){
        $grade = "B";
    }elseif($mark >= 40){
        $grade = "C";
    }else{
        $grade = "D";
    }

    $conn->query("UPDATE student_management SET name='$name', age=$age, mark=$mark, grade='$grade' WHERE id=$id");
    header("location:index.php");
};
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="max-w-sm mx-auto mt-6 bg-white shadow-lg rounded-lg p-6">
        <form action="" method="post">
            <div class="mb-4">
                <label for="name" class="block font-semiblod mb-2">Name</label>
                <input
                    class="border w-full p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    type="text"
                    name="name"
                    value="<?php echo $data['name'] ?>"
                >
            </div>

            <div class="mb-4">
                <label for="name" class="block font-semiblod mb-2">age</label>
                <input 
                    class="border w-full p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    type="number"
                    name="age"
                    value="<?php echo $data['age'] ?>"
                >
            </div>

            <div class="mb-4">
                <label for="name" class="block font-semiblod mb-2">Mark</label>
                <input
                    class="border w-full p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    type="number"
                    name="mark"
                    value="<?php echo $data['mark'] ?>"
                >
            </div>

            <!-- <div class="mb-4">
                <label for="name" class="block font-semiblod mb-2">grade</label>
                <input
                    class="border w-full p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    type="text"
                    name="grade"
                    value=""
                >
            </div> -->

            <div>
                <input 
                    class="w-full bg-blue-500 hover:bg-blue-700 p-4 rounded-lg"
                    type="submit"
                    name="submit"
                    value="submit"
                >
            </div>
        </form>
    </div>
</body>
</html>