<?php include 'templates/header.php'; ?>
<?php include 'templates/navbar.php'; ?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card-custom p-4">

<h2 class="text-center mb-4">
Login
</h2>

<form action="process/login_process.php"
method="POST">

<div class="mb-3">
<label>Email</label>
<input type="email"
name="email"
class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password"
name="password"
class="form-control">
</div>

<button class="btn btn-purple w-100">
Login
</button>

</form>

</div>

</div>

</div>

</div>

<?php include 'templates/footer.php'; ?>