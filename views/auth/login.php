<?php include "../../components/header.php" ?>;
<main class="container mt-4">
    <div class="p-5 mb-4  rounded-3 " style="max-width: 500px; margin: auto;">
        <div class="container-fluid py-2">
            <h1 class="display-6 fw-bold mb-3 text-center">Employee Login</h1>
            <p class="fs-5 mb-4 text-center">Please enter your credentials to login.</p>


            <form action="../../handlers/auth/login.php" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" placeholder="Enter your email" name="email">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" placeholder="Enter your password" name="password">
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
                <p class="mt-3 text-center">Don't have an account? <a href="register.php">Register here</a></p>
            </form>
        </div>
    </div>
</main>
<?php include "../../components/footer.php"; ?>