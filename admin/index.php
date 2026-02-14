<?php

session_start();
if(!isset($_SESSION["userID"])){
    header("Location: ../login.php");
    exit;
};
include('./template/header.php');
include('./template/sidebar.php'); 

?>


<div class="flex w-2/3   min-h-screen bg-blue-400">

    <!-- CONTENT AREA -->
    <div class=" px-10 py-10">

        <div class="bg-white rounded-xl shadow-xl p-6">

            <h2 class="text-2xl font-bold mb-6 text-gray-800">
                All Posts
            </h2>

            <table class="w-full table-fixed border-collapse">

                <!-- COLUMN WIDTH CONTROL -->
                <thead class="bg-gray-100">
                    <tr>
                        <th class="w-[10%] px-4 py-3 text-left">Index</th>
                        <th class="w-[20%] px-4 py-3 text-left">Title</th>
                        <th class="w-[40%] px-4 py-3 text-left">Article</th>
                        <th class="w-[30%] px-4 py-3 text-left">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    <?php
                    include("../db.php");
                    $userID=$_SESSION['userID'];
                    $sql_fetch = "SELECT * FROM post WHERE userID=$userID ";
                    $result = mysqli_query($connection, $sql_fetch);
                    $idx=1;
                    while ($data = mysqli_fetch_assoc($result)) {
                       
                    ?>
                        <tr class="h-28 hover:bg-gray-50">

                            <!-- ID -->
                            <td class="px-4 py-3 text-gray-700">
                                <?php echo $idx;  $idx++; ?>
                            </td>

                            <!-- TITLE -->
                            <td class="px-4 py-3 font-medium text-gray-800 truncate">
                                <?php echo htmlspecialchars($data['title']); ?>
                            </td>

                            <!-- ARTICLE (40%) -->
                            <td class="px-4 py-3 text-gray-600 overflow-hidden">
                                <div class="line-clamp-3 leading-relaxed">
                                    <?php echo htmlspecialchars($data['summary']); ?>
                                </div>
                            </td>

                            <!-- ACTION -->
                            <td class="px-4 py-3 space-x-2 whitespace-nowrap">
                                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                    <a href="./view.php ?id=<?php echo $data['id']; ?>">View</a>
                                </button>

                                <button class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                                    <a href="./edit.php ?id=<?php echo $data['id']; ?>">Edit</a>
                                </button>

                                <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                    <a
                                        href="delete.php?id=<?php echo $data['id']; ?>">
                                        Delete
                                    </a>
                               

                                </button>
                            </td>

                        </tr>
                    <?php } ?>

                </tbody>
            </table>

        </div>
    </div>
</div>

<?php include('./template/footer.php'); ?>