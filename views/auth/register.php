<?php include "../../components/header.php" ?>
<?php 
    include "../../core/functions.php";
    echo getMessage('error');
?>

<main class="container mt-4">
    <div class="p-5 mb-4  rounded-3">
        <div class="container-fluid py-2">
            <h1 class="display-6 fw-bold mb-3">Employee Registration</h1>
            <p class="fs-5 mb-4">Fill out the form below to register as an employee.</p>


            <form action="../../handlers/auth/register.php" method="POST">
                <div class="mb-3">
                    <label for="fullName" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="fullName" placeholder="Enter your full name" name="name">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="phone" placeholder="Enter your phone number" name="phone">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" placeholder="Enter your email" name="email">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" placeholder="Enter your password" name="password">
                </div>
                <div class="mb-3">
                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm your password" name="password_confirmation">
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
            </form>


        </div>
    </div>
</main>


<?php include "../../components/footer.php"; ?>