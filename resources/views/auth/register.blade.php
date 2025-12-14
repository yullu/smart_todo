@extends('layout.app')
@section('content')
    <div class="container">

            <div class="row">
                <div class="col-md-3"></div>
                <div class="col-md-6">
                    <div class="p-5 mb-4 bg-light rounded-3">
                        <h5 class="text-center"><i class="bi bi-person-lock"></i> Register an account</h5>
                        <hr>
                        @include('_message')
                        <form action="{{ route('register') }}" method="post">
                            @csrf
                           <div class="mb-3">
                               <label>Names</label>
                               <input type="text" name="name" class="form-control">
                               @error('name')
                               <span class="text-danger">{{ $message }}</span>
                               @enderror
                           </div>
                            <div class="mb-3">
                                <label>Email Address</label>
                                <input type="email" name="email" class="form-control">
                                @error('email')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" id="password" class="form-control" name="password">
                                    <span class="input-group-text" onclick="togglePassword('password', 'toggleIcon1')" style="cursor: pointer;">
                                        <i class="bi bi-eye" id="toggleIcon1"></i>
                                    </span>
                                </div>

                                @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <input type="password" id="password_confirmation" class="form-control" name="password_confirmation">
                                    <span class="input-group-text" onclick="togglePassword('password_confirmation', 'toggleIcon2')" style="cursor: pointer;">
                                        <i class="bi bi-eye" id="toggleIcon2"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <button class="btn btn-success"><i class="bi bi-box-arrow-in-right"></i> Register</button>
                            </div>

                        </form>
                    </div>

                </div>
                <div class="col-md-3"></div>
            </div>

    </div>
@endsection
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        }
    }
</script>
