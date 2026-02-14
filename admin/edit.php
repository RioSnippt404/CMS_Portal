<?php
session_start();
if (!isset($_SESSION["userID"])) {
    header("Location: ../login.php");
    exit;
};
include('./template/header.php');
include('./template/sidebar.php');
include("../db.php");

if (!isset($_GET['id'])) {
    echo "Post not available";
    exit;
}

$id = intval($_GET['id']);

$sqlView = "SELECT * FROM post WHERE id = $id";
$result = mysqli_query($connection, $sqlView);

$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Post not found";
    exit;
}
?>

<!-- CONTENT AREA -->
<div class="w-4/5 flex justify-center items-center ">

    <!-- FORM CARD -->
    <div class="bg-white w-[80%] p-5 rounded-xl shadow-2xl">

        <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">
            Edit Post
        </h2>

        <form action="../process.php" method="POST" class="space-y-6">

            <!-- TITLE -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Title
                </label>
                <input
                    type="text"
                    name="title"
                    value="<?php echo $data['title']; ?>"
                    placeholder="Enter title"
                    class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <!-- SUMMARY -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Summary
                </label>
                <input
                    type="text"
                    name="summary"
                    value="<?php echo $data['summary']; ?>"
                    placeholder="Enter summary"
                    class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <!-- CONTENT -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Content
                </label>
                <textarea
                    name="content"
                    rows="6"
                    class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none"><?php echo htmlspecialchars($data['content']); ?></textarea>


            </div>

            <!-- DATE -->
            <input
                type="hidden"
                name="date"
                value="<?php echo date('Y-m-d'); ?>">

            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">



            <!-- SUBMIT -->
            <div class="text-center">
                <input
                    type="submit"
                    name="update"
                    value="Update Post"
                    class="bg-blue-600 text-white px-10 py-3 rounded-lg font-semibold hover:bg-blue-700 transition cursor-pointer">
            </div>

        </form>

    </div>
</div>



<?php include('./template/footer.php'); ?>