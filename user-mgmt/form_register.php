<!-- form input product -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Product</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">User Registration</h2>
        <form action="create.php" method="POST">
            <div class="form-group">
                <label for="useername">username</label>
                <input type="email" class="form-control" id="username" placeholder="Your email" required>
            </div>
            <div class="form-group">
                <label for="password">password</label>
                <input type="password" class="form-control" id="username" placeholder="Your password" required>
            </div>
            <div class="form-group">
                <label for="confirmpassword">password</label>
                <input type="text" class="form-control" id="username" placeholder="Your email" required>
            </div>            
            <div class="form-group">
                <label for="fullname">fullname</label>
                <input type="number" class="form-control" id="price" name="price" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="role">role</label>
                <select class="form-control" id="role" name="role" required>
                <option value="">-- select your role --</option>
                <option value="admin">admin</option>
                <option value="visitor">visitor</option>
                <option value="admin">admin</option>
            </div>            
            <button type="submit" class="btn btn-primary mt-4"><i class="fas fa-plus"></i> Add Product</button>
        </form>

</html>