<?php
session_start();
if(!isset($_SESSION["userID"])){
    header("Location: ../login.php");
    exit;
};


include('./template/header.php');
include('./template/sidebar.php'); 

include('../db.php');

$sqlAllpost = "SELECT * FROM post ORDER BY id DESC";
$result = mysqli_query($connection, $sqlAllpost);
?>

<!-- MAIN WRAPPER -->
<div class="flex min-h-screen bg-blue-400">

    <!-- CONTENT AREA -->
    <div class="flex-1 flex justify-center py-10">

        <!-- POSTS WRAPPER -->
        <div class="w-full max-w-6xl space-y-8 px-6">

            <h1 class="text-3xl font-bold text-gray-800 mb-4">
                All Posts
            </h1>

            <?php
            if (mysqli_num_rows($result) === 0) {
                echo "<p class='text-gray-700'>No posts available.</p>";
            }

            while ($data = mysqli_fetch_assoc($result)) {
            ?>

                <!-- POST CARD -->
                <div class="bg-white
                            w-full
                            max-w-5xl
                            min-w-[700px]
                            h-[260px]
                            rounded-xl
                            shadow-lg
                            p-8
                            flex
                            flex-col">

                    <!-- TITLE -->
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">
                        <?php echo htmlspecialchars($data['title']); ?>
                    </h2>

                    <!-- SUMMARY -->
                    <p class="text-gray-600 italic mb-3 border-l-4 border-blue-500 pl-3">
                        <?php echo htmlspecialchars($data['summary']); ?>
                    </p>

                    <!-- CONTENT PREVIEW -->
                    <div class="flex-1 overflow-y-auto text-gray-700 leading-relaxed">
                        <?php echo nl2br(htmlspecialchars($data['content'])); ?>
                    </div>

                    <!-- FOOTER -->
                    <div class="mt-4 flex justify-between items-center">

                        <a
                            href="view.php?id=<?php echo $data['id']; ?>"
                            class="text-blue-600 font-semibold hover:underline"
                        >
                            Read Full →
                        </a>

                        <span class="text-sm text-gray-500">
                            Post ID: <?php echo $data['id']; ?>
                        </span>
                    </div>

                </div>

            <?php } ?>

            <!-- BACK BUTTON -->
            <div class="mt-10">
                <a
                    href="admin.php"
                    class="inline-block bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition"
                >
                    ← Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</div>

<?php include('./template/footer.php'); ?>
