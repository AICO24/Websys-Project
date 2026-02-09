<?php 
include 'server.php';

if(!isset($_COOKIE['Username'])){
    header('Location: login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-900 text-white">

    <div class="container mx-auto mt-10">
        <form action="server.php" method="POST">
            <label>Username</label>
            <label><?php echo $_COOKIE['Username'];?></label>
            <input type="submit" name="Logout" class="btn-outline-danger" value="Logout">
        </form>
    </div>

    <div class="container mx-auto mt-10">
        <h1 class="text-3xl font-bold mb-6 text-center">User List</h1>
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-700 rounded-lg">
                <thead class="bg-gray-800">
                    <tr>
                        <th class="px-4 py-2 border-b border-gray-700 text-left">ID</th>
                        <th class="px-4 py-2 border-b border-gray-700 text-left">Username</th>
                        <th class="px-4 py-2 border-b border-gray-700 text-left">Name</th>
                        <th class="px-4 py-2 border-b border-gray-700 text-left">Password</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    while ($row = mysqli_fetch_array($result)) { ?>
                    <tr class="hover:bg-gray-700">
                        <td class="px-4 py-2 border-b border-gray-700"><?php echo $row['ID']; ?></td>
                        <td class="px-4 py-2 border-b border-gray-700"><?php echo $row['username']; ?></td>
                        <td class="px-4 py-2 border-b border-gray-700"><?php echo $row['name']; ?></td>
                        <td class="px-4 py-2 border-b border-gray-700"><?php echo $row['password']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>


    
