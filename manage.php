<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<h2>All Users</h2>
<table border="1" cellpadding="10" id="userTable">
    <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Age</th><th>Email</th><th>Actions</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
<script>
$(document).ready(function() {
    $.get("api.php", function(data) {
        let rows = "";
        data.forEach(function(u) {
            rows += `<tr>
                <td>${u.id}</td>
                <td>${u.name}</td>
                <td>${u.age}</td>
                <td>${u.email}</td>
                <td>
                    <a href="edit.php?id=${u.id}">Edit</a> |
                    <button class="deleteBtn" data-id="${u.id}">Delete</button>
                </td>
            </tr>`;
        });
        $("#userTable tbody").html(rows);
    });

    $(document).on("click", ".deleteBtn", function() {
        let id = $(this).data("id");
        if (confirm("Are you sure you want to delete this user?")) {
            $.ajax({
                url: "api.php",
                type: "DELETE",
                data: JSON.stringify({ id: id }),
                success: function(res) {
                    alert(res.message);
                    location.reload(); 
                }
            });
        }
    });
});
</script>
</body>
</html>