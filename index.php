<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<h2>Add New User</h2>

<label>Enter your name:</label>
<input type="text" id="name" placeholder="Name" required><br><br>

<label>Enter your age:</label>
<input type="number" id="age" placeholder="Age" required><br><br>

<label>Enter your email:</label>
<input type="email" id="email" placeholder="Email" required><br><br>

<button id="submit">Add User</button>

<p id="response" style="color: red;"></p>

<script>
$(document).ready(function() {
    $("#submit").click(function() {
        var name = $("#name").val().trim();
        var age = $("#age").val().trim();
        var email = $("#email").val().trim();

        if (name === "" || age === "" || email === "") {
            $("#response").text(" Please fill all fields!");
            return;
        }


        var user = {
            name: name,
            age: age,
            email: email
        };

        $.ajax({
            url: "api.php",
            type: "POST",
            data: JSON.stringify(user),
            contentType: "application/json",
            success: function(res) {
                alert(res.message);
                window.location = "manage.php";
            },
            error: function() {
                $("#response").text("❌ Error while adding user!");
            }
        });
    });
});
</script>
</body>
</html>