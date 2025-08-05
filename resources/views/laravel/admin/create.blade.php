@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-main navbar-expand-lg  px-0 mx-4 shadow-none border-radius-xl z-index-sticky " id="navbarBlur"
        data-scroll="false">
        <div class="container-fluid py-1 px-3">
            @include('layouts.navbars.auth.topnav', ['title' => 'Dodeli Admina'])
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
                    <h6 class="mb-0">Dodeli Admina</h6>
                    <hr class="horizontal dark my-3">
                    {{-- <form method="POST" action="{{ route('menadzer-izmeni.update', $odeljenje->IDODELJENJA) }}"> --}}
                    <form method="POST" action="{{route('admin-management-snimi')}}">
                        @method('PATCH')
                        @csrf
                        <label for="odeljenje" class="form-label">Role</label>
                        <div class="mb-3">
                            <input type="text" class="form-control" value="{{ old('role',  prvaRecVelikoSlovo($role->NAZIV)) }}" readonly>
                            <input type="hidden" name="role" value="{{$role->ID}}">
                        </div>

                        <label class="form-label">Radnik</label>
                        <select name="radnik" id="radnik" class="form-control"  placeholder="Pretraži radnika">
                            <option value="" selected></option>
                            @foreach ($radnici as $radnik)
                                <option value="{{ $radnik->SIFRA_RADNIKA }}" {{ old('radnik', ) == $radnik->SIFRA_RADNIKA ? 'selected' : '' }}>{{ svakaRecPocetnoVelikoSlovo($radnik->RADNIK) }}</option>
                            @endforeach
                        </select>
                        @error('radnik') <p class='text-danger text-xs pt-1'> {{ $message }} </p> @enderror
                        {{-- <label for="radnik" class="form-label">Radnik</label>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="radnik" name="radnik" value="{{ old('name') }}">
                            @error('name')
                                <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                            @enderror
                        </div> --}}
                        {{-- <label class="mt-4"> Description</label>
                        <textarea name="description" rows="4" class="w-100 form-control">{{ old('description', $role->description) }}</textarea>
                        @error('description')
                            <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                        @enderror --}}
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('admin-management') }}" class="btn btn-light m-0">Nazad</a>
                            <button type="submit" class="btn bg-gradient-primary m-0 ms-2">Snimi</button>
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
