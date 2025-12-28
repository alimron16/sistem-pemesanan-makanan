@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 text-center">
                <h4 class="mb-0 fw-bold">{{ __('Verify Your Email Address') }}</h4>
            </div>

            <div class="card-body p-4 text-center">
                @if (session('resent'))
                    <div class="alert alert-success" role="alert">
                        {{ __('A fresh verification link has been sent to your email address.') }}
                    </div>
                @endif

                <p class="mb-3">{{ __('Before proceeding, please check your email for a verification link.') }}</p>
                <p class="mb-0">{{ __('If you did not receive the email') }},</p>
                
                <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 m-0 align-baseline text-decoration-none fw-bold">{{ __('click here to request another') }}</button>.
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
