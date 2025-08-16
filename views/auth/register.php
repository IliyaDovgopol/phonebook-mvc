<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">Register</h5>
        <?php if(!empty($error)): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
        <form method="post" action="/register">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Login</label>
              <input name="login" class="form-control" maxlength="16" pattern="[A-Za-z0-9]{1,16}" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" minlength="6" required>
              <div class="form-text">Minimum 6 characters, uppercase+lowercase letters and numbers</div>
            </div>
          </div>
          <button class="btn btn-primary w-100 mt-3">Create</button>
        </form>
      </div>
    </div>
  </div>
</div>
