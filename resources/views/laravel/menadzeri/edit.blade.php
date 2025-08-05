@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-main navbar-expand-lg  px-0 mx-4 shadow-none border-radius-xl z-index-sticky " id="navbarBlur"
        data-scroll="false">
        <div class="container-fluid py-1 px-3">
            @include('layouts.navbars.auth.topnav', ['title' => $odeljenje->SIFRA_ODG_LICA ? 'Izmeni menadžera' : 'Dodeli menadžera'])
            <div class="sidenav-toggler sidenav-toggler-inner d-xl-block d-none ">
                <a href="javascript:;" class="nav-link p-0">
                    <div class="sidenav-toggler-inner">
                        <i class="sidenav-toggler-line bg-white"></i>
                        <i class="sidenav-toggler-line bg-white"></i>
                        <i class="sidenav-toggler-line bg-white"></i>
                    </div>
                </a>
            </div>
            <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                <div class="ms-md-auto pe-md-3 d-flex align-items-center">

                </div>
                <ul class="navbar-nav  justify-content-end">
                    <li class="nav-item d-flex align-items-center">
                        @include('auth.logout')
                    </li>
                    <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                        <a href="javascript:;" class="nav-link text-white p-0" id="iconNavbarSidenav">
                            <div class="sidenav-toggler-inner">
                                <i class="sidenav-toggler-line bg-white"></i>
                                <i class="sidenav-toggler-line bg-white"></i>
                                <i class="sidenav-toggler-line bg-white"></i>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->
    {{-- @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif --}}
    <div class="container-fluid py-4">
        <div class="row mb-5">
            <div class="col-lg-9 col-12 mx-auto">
                <div class="card card-body mt-5">
                    <h6 class="mb-0">{{$odeljenje->menadzer->RADNIK  ? 'Izmeni ' : 'Dodeli '}}menadžera odeljenja</h6>
                    <hr class="horizontal dark my-3">
                    <form method="POST" action="{{ route('menadzer-izmeni.update', $odeljenje->IDODELJENJA) }}">
                        @method('PATCH')
                        @csrf
                        <div class="col-12 col-md-12 ms-auto mt-3 text-start">
                            <label for="odeljenje" class="form-label">Odeljenje</label>
                            <div class="mb-3">
                                <input type="text" class="form-control" value="{{ old('odeljenje',  prvaRecVelikoSlovo($odeljenje->NAZIV)) }}" readonly>
                                {{-- <input type="hidden" name="idodeljenje" value="{{$odeljenje->IDODELJENJA }}"> --}}
                            </div>
                        </div>


                        <div class="col-12 col-md-12 ms-auto mt-3 text-start">
                            <label class="form-label">Radnik</label>
                            <select name="radnik" id="radnik" class="form-control"  placeholder="Pretraži radnika">
                                <option value="" selected></option>
                                @foreach ($radnici as $radnik)
                                    <option value="{{ $radnik->SIFRA_RADNIKA }}" {{ $radnik->SIFRA_RADNIKA == old('radnik', $odeljenje->SIFRA_ODG_LICA) ? 'selected' : '' }}>{{ svakaRecPocetnoVelikoSlovo($radnik->RADNIK) }}</option>
                                @endforeach
                            </select>
                            @error('radnik') <p class='text-danger text-xs pt-1'> {{ $message }} </p> @enderror
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('menadzer-odeljenja') }}" class="btn btn-light m-0">Nazad</a>
                            @can('manage-users', auth()->user())
                                <button type="submit" class="btn bg-gradient-primary m-0 ms-2">Snimi</button>
                            @endcan
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @include('layouts.footers.auth.footer')
    </div>
@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const choicesRadnik = new Choices('#radnik', {
            searchPlaceholderValue: "Pretraži radnika",
            itemSelectText: 'Klinkni da odabereš',
            searchFields: ['label', 'value'],
        });
    });
</script>

@endpush
