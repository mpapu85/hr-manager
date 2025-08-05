@extends('layouts.app', ['class' => 'error-page'])

@section('content')
    <main class="main-content  mt-0">
        <div class="page-header min-vh-100" style="background-image: url('/assets/img/illustrations/403.svg');">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-7 mx-auto text-center">
                        <h1 class="display-1 text-bolder text-primary">Error 403</h1>
                        <h2>Link koji ste koristili je istekao. Zatražite novu vezu za resetovanje lozinke</h2>
                        <a href="{{route('reset-password')}}" class="btn bg-gradient-dark mt-4 fadeIn2 fadeInBottom">Reset Lozinke</a>

                    </div>
                </div>
            </div>
        </div>
    </main>
    @include('layouts.footers.auth.desc-footer')
@endsection

{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Expired</title>
</head>
<body>
    <h1>Link Expired</h1>
    <p>The link you used has expired. Please request a new password reset link.</p>
</body>
</html> --}}
