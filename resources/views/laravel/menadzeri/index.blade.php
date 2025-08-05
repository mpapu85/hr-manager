@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-main navbar-expand-lg  px-0 mx-4 shadow-none border-radius-xl z-index-sticky " id="navbarBlur"
        data-scroll="false">
        <div class="container-fluid py-1 px-3">
            @include('layouts.navbars.auth.topnav', ['title' => 'Menadžeri odeljenja'])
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
                    {{-- <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                        <a href="javascript:;" class="nav-link text-white p-0" id="iconNavbarSidenav">
                            <div class="sidenav-toggler-inner">
                                <i class="sidenav-toggler-line bg-white"></i>
                                <i class="sidenav-toggler-line bg-white"></i>
                                <i class="sidenav-toggler-line bg-white"></i>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item px-3 d-flex align-items-center">
                        <a href="javascript:;" class="nav-link text-white p-0">
                            <i class="fa fa-cog fixed-plugin-button-nav cursor-pointer"></i>
                        </a>
                    </li> --}}
                </ul>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->
    <div class="container-fluid py-4">
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="mb-0">Pregled menadžera za odeljenja</h5>
                            {{-- <a href="" class="btn bg-gradient-success btn-sm float-end mb-0">Dodaj menadžera</a> --}}
                    </div>
                    <div class="px-4" id="alert">
                        @include('components.alert')
                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="datatable-menadzeri">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Odeljenje
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Menadžer (Prezime, Ime)
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Email
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Akcija
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($odeljenja as $odeljenje)
                                    <tr>
                                        {{-- <td class="text-sm font-weight-normal">{{ utf8_konverter($odeljenje->NAZIV) }}</td> --}}
                                        <td class="text-sm font-weight-normal">{{ prvaRecVelikoSlovo($odeljenje->NAZIV) }}</td>
                                        {{-- <td class="text-sm font-weight-normal">{{ Str::headline(utf8_konverter($odeljenje->menadzer->RADNIK )) }}</td> --}}
                                        <td class="text-sm font-weight-normal">{{ svakaRecPocetnoVelikoSlovo($odeljenje->menadzer->RADNIK) }}</td>
                                        <td class="text-sm font-weight-normal">{{ $odeljenje->menadzer->LICNI_MAIL }}</td>
                                        <td class="text-sm">
                                            <span class="d-flex">
                                                @can('manage-users', auth()->user())
                                                    <a href="{{ route('menadzer-izmeni', $odeljenje->IDODELJENJA) }}" class="me-3"  data-bs-toggle="tooltip"
                                                    {{-- <a href="" id="test" class="me-3" type="button" data-bs-toggle="tooltip" data-bs-target="#menadzer-modal" --}}
                                                         data-bs-original-title="{{$odeljenje->menadzer->RADNIK  ? 'Izmeni menadžera' : 'Dodeli menadžera'}}">
                                                        <i class="{{$odeljenje->menadzer->RADNIK ? 'fas fa-user-edit' : 'fa fa-user-plus'}} text-secondary"></i>
                                                    </a>
                                                    @if ($odeljenje->SIFRA_ODG_LICA)
                                                    <form action="{{ route('menadzer-izmeni-obrisi', $odeljenje->IDODELJENJA) }}" method="post" id="form-obrisi-menadzera">
                                                        @method('PATCH')
                                                        @csrf
                                                        <button
                                                            onclick="return potvrdiBrisanje()"
                                                            data-bs-toggle="tooltip" data-bs-original-title="Obriši menadžera"
                                                            class="border-0 bg-white">
                                                            <i class="fas fa-trash text-danger"></i>
                                                        </button>
                                                    </form>
                                                    @endif

                                                @endcan
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- <!-- Dodeli  / izmeni menadzera modal -->
                    <div class="modal fade" id="menadzer-modal" tabindex="-1" role="dialog" aria-labelledby="menadzer-modalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="menadzer-modalLabel">{{ $odeljenje->menadzer->RADNIK  ? 'Izmeni menadžera' : 'Dodeli menadžera'}}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    {{$odeljenje->menadzer->RADNIK}}
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Odustani</button>
                                    <button type="button" class="btn bg-gradient-primary">Snimi izmene</button>
                                </div>
                            </div>
                        </div>
                    </div> --}}


                </div>
            </div>
        </div>
        @include('layouts.footers.auth.footer')
    </div>
@endsection

@push('js')
    <script>
        const datatableMenadzeri = new simpleDatatables.DataTable("#datatable-menadzeri", {
            searchable: true,
            fixedHeight: true,
            columns: [
                {
                    select: [3],
                    sortable: false
                },
                {
                    select: [2],
                    sortable: false
                }
            ],
            labels: {
                placeholder: "Pretraga...",
                perPage: "{select} odeljenje po stranici",
                noRows: "Nisu pronađeni podaci",
                info: "Prikazujem {start} do {end} od {rows} odeljenja"
            }
        });


        function potvrdiBrisanje()
        {
            if(confirm('Da li ste sigurni da želite da obrišete menadžera odeljenja?') === true){
                document.getElementById('#form-obrisi-menadzera').submit();
            }else{
                return false;
            }
        }

    </script>
@endpush
