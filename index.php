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
        <!-- Bootstrap (optional) -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
    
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
                        <th class="px-4 py-2 border-b border-gray-700 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    while ($row = mysqli_fetch_array($result)) { ?>
                    <tr class="hover:bg-gray-700">
                        <td class="px-4 py-2 border-b border-gray-700"><?php echo $row['ID']; ?></td>
                        <td class="px-4 py-2 border-b border-gray-700"><?php echo $row['Username']; ?></td>
                        <td class="px-4 py-2 border-b border-gray-700"><?php echo $row['Name']; ?></td>
                        <td class="px-4 py-2 border-b border-gray-700"><?php echo $row['Password']; ?></td>
                        <td class="px-4 py-2 border-b border-gray-700">
                            <button type="button" class="btn btn-ghost edit-btn"
                                data-id="<?php echo $row['ID']; ?>"
                                data-username="<?php echo htmlspecialchars($row['Username'], ENT_QUOTES); ?>"
                                data-name="<?php echo htmlspecialchars($row['Name'], ENT_QUOTES); ?>">
                                Edit
                            </button>
                            <form action="server.php" method="post" style="display:inline">
                                <input type="hidden" name="id" value="<?php echo $row['ID']; ?>">
                                <input type="hidden" name="action" value="delete">
                                <button type="submit" name="Delete" class="btn btn-danger" onclick="return confirm('Delete this user?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

        <!-- Edit Modal (Bootstrap) -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-light">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit User</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="editForm" action="server.php" method="post">
                        <input type="hidden" name="id" id="modal-id">
                        <input type="hidden" name="action" value="update">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="modal-username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="modal-username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="modal-name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="modal-name" name="name">
                            </div>
                            <div class="mb-3">
                                <label for="modal-password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="modal-password" name="password" placeholder="Leave blank to keep current password">
                                <div class="form-text">Leave blank to keep existing password</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="Update" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS (for modal) -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            (function(){
                var editModalEl = document.getElementById('editModal');
                var bsModal = new bootstrap.Modal(editModalEl);
                document.querySelectorAll('.edit-btn').forEach(function(btn){
                    btn.addEventListener('click', function(e){
                        var id = this.getAttribute('data-id');
                        var username = this.getAttribute('data-username');
                        var name = this.getAttribute('data-name');
                        document.getElementById('modal-id').value = id;
                        document.getElementById('modal-username').value = username;
                        document.getElementById('modal-name').value = name;
                        document.getElementById('modal-password').value = '';
                        bsModal.show();
                    });
                });
            })();
        </script>
</body>
</html>


    
