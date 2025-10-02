<!DOCTYPE html>
<html lang="en">
<head>
    <title>Laravel 12 Conditional Validation required_if,nullable And More - ItStuffSolutiotions</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
 
    <!-- Bootstrap 5.3.8 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="card mt-5 shadow-lg border-0">
        <h3 class="card-header p-3 bg-primary text-white">
            Laravel 12 Conditional Validation required_if,nullable And More - ItStuffSolutiotions
        </h3>
        <div class="card-body">
            @session('success')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endsession
            <form method="POST" action="{{ route('validate') }}">
                @csrf
 
                <!-- <div class="mb-3">
                    <label class="form-label" for="start_date">subscription_type:</label>
                    <input 
                        type="text"
                        name="subscription_type"
                        id="subscription_type"
                        class="form-control @error('subscription_type') is-invalid @enderror"
                        >
 
                    @error('subscription_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                 <div class="mb-3">
                    <label class="form-label" for="end_date">payment_method:</label>
                    <input 
                        type="text"
                        name="payment_method"
                        id="payment_method"
                        class="form-control @error('payment_method') is-invalid @enderror"
                        >
 
                    @error('payment_method')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div> -->
                 <!-- <div class="mb-3">
                    <label class="form-label" for="start_date">password:</label>
                    <input 
                        type="password"
                        name="password"
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        >
 
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="start_date">password_confirmation:</label>
                    <input 
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control @error('password_confirmation') is-invalid @enderror"
                        >
 
                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div> -->
                 <!-- <div class="mb-3">
                    <label class="form-label" for="start_date">phone:</label>
                    <input 
                        type="text"
                        name="phone"
                        id="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        >
 
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="start_date">email:</label>
                    <input 
                        type="email"
                        name="email"
                        id="email"
                        class="form-control @error('email') is-invalid @enderror"
                        >
 
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div> -->
                <!-- <div class="mb-3">
                    <label class="form-label" for="start_date">email:</label>
                    <input 
                        type="text"
                        name="email"
                        id="email"
                        class="form-control @error('email') is-invalid @enderror"
                        >
 
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="start_date">phone:</label>
                    <input 
                        type="text"
                        name="phone"
                        id="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        >
 
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="start_date">username:</label>
                    <input 
                        type="text"
                        name="username"
                        id="username"
                        class="form-control @error('username') is-invalid @enderror"
                        >
 
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div> -->
               
                <div class="mb-3">
                    <label class="form-label" for="start_date">status:</label>
                    <input 
                        type="text"
                        name="status"
                        id="status"
                        class="form-control @error('status') is-invalid @enderror"
                        >
 
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="start_date">reason:</label>
                    <input 
                        type="text"
                        name="reason"
                        id="reason"
                        class="form-control @error('reason') is-invalid @enderror"
                        >
 
                    @error('reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            
                <div class="mb-3">
                    <button class="btn btn-success btn-submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
 
<!-- Bootstrap 5.3.8 JS (with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>