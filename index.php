<?php include "database/database.php"; ?>

<?php include "insert.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <?php include "header.php"; ?>

    <div class="mx-auto mt-10 max-w-7xl">

        <!-- form card -->
        <div class="bg-white shadow-lg rounded-lg">
            <!-- form heading -->
            <h1 class="text-center font-bold text-2xl bg-blue-950 text-white p-3 rounded-t-lg">
                Add New Student
            </h1>

            <!-- student form -->
            <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 p-6">
                <!-- Name Form -->
                <div >
                    <label class="block mb-2 font-medium text-gray-700">Enter Student Name</label>
                    <input 
                        type="text" 
                        name="student_name"
                        class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="Enter Student Name"
                    >
                </div>

                <!-- Age Form-->
                <div>
                    <label class="block mb-2 font-medium text-gray-700">Enter Student Age</label>
                    <input 
                        type="number" 
                        name="student_age"
                        class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="Enter Student Age"
                    >
                </div>

                <!-- Mark Form -->
                <div>
                    <label class="block mb-2 font-medium text-gray-700">Enter Student Mark</label>
                    <input 
                        type="number" 
                        name="student_mark"
                        class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="Enter Student Mark"
                    >
                </div>

                <!-- Submit button -->
                <button class="col-span-3 justify-self-center w-2xl text-white bg-blue-500 rounded-lg p-2 hover:bg-blue-700 transition cursor-pointer font-semibold"
                 name="add_student">Add Student</button>
            </form>
        </div>
    </div>

    <?php $student_management = $conn->query("SELECT * FROM student_management"); ?>

    <!-- Student List Card -->
    <div class="bg-white shadow-lg rounded-lg mt-8 mx-auto max-w-7xl">

        <!-- Table heading -->
        <h2 class="bg-blue-950 text-white p-3 text-2xl font-bold text-center rounded-t-lg">
            Student List
        </h2>
        
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-200">
                    <tr class="hover:bg-gray-100">
                        <th class="p-4 text-left">ID</th>
                        <th class="p-4 text-left">Name</th>
                        <th class="p-4 text-left">Age</th>
                        <th class="p-4 text-left">Mark</th>
                        <th class="p-4 text-left">Grade</th>
                        <th class="p-4 text-left">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while( $list = $student_management->fetch_assoc()): ?>
                    <tr class="border-b hover:bg-gray-100">
                        <td class="p-4 text-left"><?php echo $list['id'] ?></td>
                        <td class="p-4 text-left"><?php echo $list['name'] ?></td>
                        <td class="p-4 text-left"><?php echo $list['age'] ?></td>
                        <td class="p-4 text-left"><?php echo $list['mark'] ?></td>
                        <td class="p-4 text-left"><?php echo $list['grade'] ?></td>
                        <td class="p-4 text-left">
                            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                                <a href="edit.php?id=<?php echo $list['id'] ?>">
                                    Edit
                                </a>
                            </button>
                            <button class="bg-red-600 text-white px-4 py-2 rounded-lg">
                                <a href="delete.php?id=<?php echo $list['id'] ?>">
                                    Delete
                                </a>
                            </button>
                        </td>
                    </tr>
                    <?php endwhile ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>

