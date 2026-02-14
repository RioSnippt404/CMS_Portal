<?php
session_start();
if(!isset($_SESSION["userID"])){
    header("Location: ../login.php");
    exit;
};



include('./template/header.php');
include('./template/sidebar.php'); 

?>




<!-- CONTENT AREA -->
<div class="w-4/5 flex justify-center items-center ">

    <!-- FORM CARD -->
    <div class="bg-white w-[80%] p-5 rounded-xl shadow-2xl">

        <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">
            Create New Post
        </h2>

        <form action="../process.php" method="POST" class="space-y-6">

            <!-- TITLE -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Title
                </label>
                <input
                    required
                    type="text"
                    name="title"
                    placeholder="Enter title"
                    class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <!-- SUMMARY -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Summary
                </label>
                <input
                    required
                    type="text"
                    name="summary"
                    placeholder="Enter summary"
                    class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <!-- CONTENT -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Content
                </label>
                <textarea
                    required
                    name="content"
                    rows="6"
                    placeholder="Write full content here..."
                    class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none"></textarea>
            </div>

            <!-- DATE -->
            <input
                reqired
                type="hidden"
                name="date"
                value="<?php echo date('Y-m-d'); ?>">

            <!-- SUBMIT -->
            <div class="text-center">
                <input
                    type="submit"
                    name="submit"
                    value="Publish Post"
                    class="bg-blue-600 text-white px-10 py-3 rounded-lg font-semibold hover:bg-blue-700 transition cursor-pointer">
            </div>

        </form>

    </div>
</div>

</div>
<?php
if (isset($_GET['error'])) {

    if ($_GET['error'] == 'title') {
        echo "<p class='text-red-600 text-center mb-4'>Please enter title</p>";
    }

    if ($_GET['error'] == 'summary') {
        echo "<p class='text-red-600 text-center mb-4'>Please enter summary</p>";
    }

    if ($_GET['error'] == 'content') {
        echo "<p class='text-red-600 text-center mb-4'>Please enter content</p>";
    }
}
?>


<?php
session_abort();
 include('./template/footer.php'); ?>