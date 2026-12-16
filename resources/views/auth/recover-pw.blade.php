@extends('auth.layouts.app')

@section('content')
                                            <h1 class="h5 mb-1">Reset Password</h1>
                                            <p class="text-muted mb-4">Enter your email address and we'll send you an email with instructions to reset your password.</p>
                                            <form>
                                                <div class="form-group">
                                                    <label for="exampleInputEmail">Email Address</label>
                                                    <input type="email" class="form-control form-control-user" id="exampleInputEmail" placeholder="Email Address">
                                                </div>
                                                <a href="" class="btn btn-success btn-block"> Log In </a>
                                                
                                            </form>

                                            <div class="row mt-5">
                                                <div class="col-12 text-center">
                                                    <p class="text-muted">Already have account?  <a href="{{ route('login') }}" class="text-muted font-weight-medium ml-1"><b>Sign In</b></a></p>
                                                    <p class="text-muted mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-muted font-weight-medium ml-1"><b>Sign Up</b></a></p>
                                                </div> <!-- end col -->
                                            </div>
@endsection