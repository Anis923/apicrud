<?php
$conn = new mysqli("localhost", "root", "", "db_api");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM tbl_users WHERE id=$id");
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<h2>Edit User</h2>
<form id="editForm">
    <input type="hidden" id="id" value="<?php echo $user['id']; ?>">
    <input type="text" id="name" value="<?php echo $user['name']; ?>" required><br><br>
    <input type="number" id="age" value="<?php echo $user['age']; ?>" required><br><br>
    <input type="email" id="email" value="<?php echo $user['email']; ?>" required><br><br>
    <button type="submit">Update</button>
</form>
<script>
$("#editForm").submit(function(e){
    e.preventDefault();
    let user = {
        id: $("#id").val(),
        name: $("#name").val(),
        age: $("#age").val(),
        email: $("#email").val()
    };

    $.ajax({
        url: "api.php",
        type: "PUT",
        data: JSON.stringify(user),
        success: function(res){
            alert(res.message);
            window.location = "manage.php";
        }
    });
});
</script>
</body>
</html>