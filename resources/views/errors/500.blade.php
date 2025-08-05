@extends('layouts.app', ['class' => 'error-page'])

@section('content')
    <main class="main-content  mt-0">
        <div class="page-header min-vh-100" style="background-image: url('/assets/img/illustrations/404.svg');">
            {{-- <span class="mask bg-gradient-warning opacity-4"></span> --}}
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-7 mx-auto text-center">
                        <h1 class="display-1 text-bolder text-primary">Error 500</h1>
                        <h2 >Nešto nije u redu</h2>
                        <p class="lead fadeIn2 fadeInBottom text-primary">Predlažemo vam da odete na profil stranicu, ako se ovaj problem ponavlja obratite se administratoru.</p>
                        {{-- <a href="{{route('profil-info', auth()->user()->SIFRA_RADNIKA)}}" class="btn bg-gradient-dark mt-4 fadeIn2 fadeInBottom">Idi na profil</a> --}}
                    </div>
                </div>
            </div>
        </div>
    </main>
    @include('layouts.footers.auth.desc-footer')
@endsection
