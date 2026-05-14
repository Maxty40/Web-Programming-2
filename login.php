<form method="POST" action="controller/users.php">
    <div class="card col-md-8 m-auto">
        <div class="card-header text-center text-bg-primary ">
            <h2 style="font-weight: 900;">Login</h2>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </div>
    </div>
</form>