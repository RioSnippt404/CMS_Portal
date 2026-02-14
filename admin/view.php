<?php

session_start();
if(!isset($_SESSION["userID"])){
    header("Location: ../login.php");
    exit;
};

include('./template/header.php');
include('./template/sidebar.php');
include("../db.php");

/* -------------------------
   VALIDATE ID
-------------------------- */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<p class='text-center text-red-600 mt-10'>Invalid post</p>";
    exit;
}

$id = intval($_GET['id']);

/* -------------------------
   FETCH POST
-------------------------- */
$userID=$_SESSION['userID'];
$sqlView = "SELECT * FROM post WHERE id = $id  ";
$result  = mysqli_query($connection, $sqlView);

$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<p class='text-center text-red-600 mt-10'>Post not found</p>";
    exit;
}
?>

<!-- MAIN WRAPPER -->
<div class="flex min-h-screen ml-10 bg-blue-400">

    <!-- CONTENT AREA -->
    <div class="flex-1 flex justify-center py-10">

        <!-- POST CARD -->
        <div class="bg-white
                   
                    max-w-5xl
                    min-w-[500px]
                    h-[80vh]
                    rounded-xl
                    shadow-xl
                    p-10
                    flex
                    flex-col">

            <!-- TITLE -->
            <h1 class="text-4xl font-bold text-gray-800 mb-4">
                <?php echo htmlspecialchars($data['title']); ?>
            </h1>

            <!-- SUMMARY -->
            <p class="text-lg text-gray-600 mb-6 italic border-l-4 border-blue-500 pl-4">
                <?php echo htmlspecialchars($data['summary']); ?>
            </p>

            <!-- CONTENT -->
            <div class="flex-1 overflow-y-auto pr-4 text-gray-700 leading-relaxed">
                <?php echo nl2br(htmlspecialchars($data['content'])); ?>
            </div>

            <!-- FOOTER -->
            <div class="mt-6">
                <a
                    href="index.php"
                    class="inline-block bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition"
                >
                    ← Back to Posts
                </a>
            </div>

        </div>
    </div>
</div>

<?php include('./template/footer.php'); ?>
