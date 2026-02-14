<?php 
session_start();

$_SESSION = [];          // wipe session variables
session_unset();         // clear them
session_destroy();
include("./admin/template/header.php"); ?>

<div class="w-full flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">

        <h2 class="text-2xl font-bold text-center mb-6">Login</h2>

        <form action="process.php" method="POST" class="space-y-4">

            <div>
                <label class="block text-sm font-medium text-gray-700">
                    Username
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
                    Password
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
                name="login"
                class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition"
            >
                Login
            </button>

            <p class="text-center text-sm mt-3">
                Don't have an account? 
                <a href="./register.php" class="text-blue-600 font-semibold hover:underline">
                    Register
                </a>    
            </p>

        </form>
    </div>
</div>

<?php include("./admin/template/footer.php"); ?>
