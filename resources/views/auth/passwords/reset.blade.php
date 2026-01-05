@extends('layouts.blog')

@section('content')
    <div class="row justify-content-center mt-5">
        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">Reset Password</h4>
                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <input type="hidden" name="email" value="{{ $email }}">

                        <div class="mb-3">
                            <label class="small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" value="{{ $email ?? old('email') }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="small fw-bold">New Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="small fw-bold">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold">Reset Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
