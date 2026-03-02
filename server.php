<?php
include 'config.php';

// sql query select all
$result = mysqli_query($db, "SELECT * FROM tbl_users");

// Login Button
if(isset ($_POST['Login'])){
    extract($_POST);

    $sql = mysqli_query($db, "SELECT * FROM tbl_users where Username='$username' and Password='$password'");
    $row = mysqli_fetch_array($sql);
    
    if(is_array($row)) {   
        $_COOKIE['username'] = $row['Username'];
        setcookie('Username', $username, time() + (86400 * 30));
        header("Location: index.php");
    }


    else
    {
        echo "Invalid Username and Password";
    }
}



// Register Button
if(isset ($_POST['Register'])){
    header("Location: register.php");
}

// Submit Button
if(isset ($_POST['Submit'])){
    $username = $_POST['username'];
    $name = $_POST['name'];
    $password = $_POST['password'];

    if(empty($username) || empty($password) )
    {
        echo 'Please input Username and Password';
    }

    else
    {
        $sql = "INSERT INTO tbl_users (Username, Name, Password) VALUES ('$username', '$name', '$password')";
        mysqli_query($db, $sql);
        header("Location: index.php");
    }   
}

// Logout

if(isset ($_POST['Logout'])) {
    $username = $_COOKIE['Username'];
    setcookie('Username', $username, time()-1);
    header('Location: index.php');
}

// Delete user
if ((isset($_POST['action']) && $_POST['action'] === 'delete') || isset($_POST['Delete'])) {
    $id = intval($_POST['id']);
    if ($id > 0) {
        $stmt = mysqli_prepare($db, "DELETE FROM tbl_users WHERE ID=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header('Location: index.php');
    exit;
}

// Update user (from edit.php)
if ((isset($_POST['action']) && $_POST['action'] === 'update') || isset($_POST['Update'])) {
    $id = intval($_POST['id']);
    $username = $_POST['username'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    if ($id > 0) {
        // If password is empty, keep existing password
        if (trim($password) === '') {
            $stmt = mysqli_prepare($db, "UPDATE tbl_users SET Username=?, Name=? WHERE ID=?");
            mysqli_stmt_bind_param($stmt, "ssi", $username, $name, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } else {
            $stmt = mysqli_prepare($db, "UPDATE tbl_users SET Username=?, Name=?, Password=? WHERE ID=?");
            mysqli_stmt_bind_param($stmt, "sssi", $username, $name, $password, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
    header('Location: index.php');
    exit;
}
?>