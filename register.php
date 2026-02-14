<?php include("./admin/template/header.php"); ?>

<div class="w-full flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">

        <h2 class="text-2xl font-bold text-center mb-6">Register</h2>

        <form action="process.php" method="POST" class="space-y-4">

            <div>
                <label class="block text-sm font-medium text-gray-700">
                    Enter your username
                </label>
                <input 
                    type="text" 
                    name="username"
                    class="w-full mt-1 p-2 border rounded focus:ring-2 focus:ring-blue-500 outline-none"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">
                    Enter your password
                </label>
                <input 
                    type="password" 
                    name="password"
                    class="w-full mt-1 p-2 border rounded focus:ring-2 focus:ring-blue-500 outline-none"
                    required
                >
            </div>

            <button 
                type="submit" 
                name="register"
                class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition"
            >
                Register
            </button>

        </form>
    </div>
</div>

<?php include("./admin/template/footer.php"); ?>
