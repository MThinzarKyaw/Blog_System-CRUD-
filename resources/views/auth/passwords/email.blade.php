<div class="card p-4 shadow-sm border-0" style="max-width: 400px; margin: 100px auto;">
    <h4 class="text-center fw-bold">Reset Password</h4>
    <p class="text-muted small text-center">Enter your email to receive a reset link.</p>
    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <button class="btn btn-primary w-100">Send Reset Link</button>
    </form>
</div>
