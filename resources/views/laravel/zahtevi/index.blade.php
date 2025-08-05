@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-main navbar-expand-lg  px-0 mx-4 shadow-none border-radius-xl z-index-sticky " id="navbarBlur"
        data-scroll="false">
        <div class="container-fluid py-1 px-3">
            @include('layouts.navbars.auth.topnav', ['title' => 'Pregled zahteva za godišnji'])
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
                    {{-- <li class="nav-item px-3 d-flex align-items-center">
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
        <div class="d-sm-flex justify-content-between">
            <div class="d-flex">
                <form action="{{route('radnik-zahtev')}}" method="get">
                <div class="dropdown d-inline">
                    <a href="javascript:;" class="btn btn-outline-white dropdown-toggle " data-bs-toggle="dropdown"
                        id="navbarDropdownMenuLink2">
                        Filter
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3" aria-labelledby="navbarDropdownMenuLink2"
                        data-popper-placement="left-start">
                        <li><button class="dropdown-item border-radius-md" type="submit" name="status" >Status: Svi</button></li>
                        <li><button class="dropdown-item border-radius-md" type="submit" name="status" value="0">Status: Na čekanju</button></li>
                        <li><button class="dropdown-item border-radius-md" type="submit" name="status" value="1">Status: Odobreni</button></li>
                        <li><button class="dropdown-item border-radius-md" type="submit" name="status" value="2">Status: Odbijeni</button></li>
                        {{-- <li>
                            <hr class="horizontal dark my-2">
                        </li>
                        <li><a class="dropdown-item border-radius-md text-danger" href="javascript:;">Remove
                                Filter</a></li> --}}
                    </ul>
                </div>
                </form>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="mb-0">Pregled  zahteva</h5>
                    </div>
                    <div class="px-4" id="alert">
                        @include('components.alert')
                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="datatable-basic">
                            <thead class="thead-light">
                                <tr>
                                    {{-- <th>ID</th> --}}
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Prezime i Ime
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Godina obračuna
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Od datum
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Do datum
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Razlog
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Status
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Akcija
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($zahtevi as $zahtev)
                                    <tr>
                                        {{-- <td>{{$zahtev->ID}}</td> --}}
                                        <td class="text-sm font-weight-normal">
                                            {{ svakaRecPocetnoVelikoSlovo($zahtev->radnik?->RADNIK) }}
                                        </td>
                                        <td class="text-sm font-weight-normal">{{ $zahtev->GODINA_OBRACUNA }}</td>
                                        <td class="text-sm font-weight-normal">{{ $zahtev->OD_DATUMA->format('d.m.Y') }}</td>
                                        <td class="text-sm font-weight-normal">{{ $zahtev->DO_DATUMA->format('d.m.Y') }}</td>
                                        <td class="text-sm font-weight-normal">{{ prvaRecVelikoSlovo($zahtev->RAZLOG) }}</td>
                                        <td class="text-sm font-weight-normal">
                                            @if ($zahtev->naCekanju())
                                                <span class="badge bg-gradient-info">Na čekanju</span>
                                            @elseIf($zahtev->odobren())
                                                <span class="badge bg-gradient-success">Odobren</span>
                                            @elseIf($zahtev->odbijen())
                                                <span class="badge bg-gradient-danger">Odbijen</span>
                                            @endif
                                        </td>
                                        <td class="text-sm">
                                            <span class="d-flex">
                                                @can('update', $zahtev)
                                                    <a href="{{ route('radnik-zahtev-edit', $zahtev->ID) }}" class="me-3"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Izmeni zahtev">
                                                        <i class="fas fa-user-edit text-secondary"></i>
                                                    </a>
                                                @endcan
                                                @can('delete', $zahtev)
                                                    <form action="{{ route('radnik-zahtev.destroy', $zahtev->ID) }}" method="post" id="form-obrisi-zahtev">
                                                        @method('DELETE')
                                                        @csrf
                                                        <button
                                                            onclick="return potvrdiBrisanje()"
                                                            data-bs-toggle="tooltip" data-bs-original-title="Obriši zahtev"
                                                            class="border-0 bg-white">
                                                            <i class="fas fa-trash text-danger"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </span>

                                            {{-- <div class="dropdown d-inline">
                                                <a href="javascript:;" class="btn btn-icon  bg-gradient-primary dropdown-toggle " data-bs-toggle="dropdown"
                                                    id="navbarDropdownMenuLink2">
                                                    Akcija
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3" aria-labelledby="dropdownMenuButton">
                                                  <li>
                                                    <a class="dropdown-item" href="{{route('radnik-zahtev-edit', $zahtev->ID)}}" data-bs-toggle="tooltip"
                                                        data-bs-original-title="Izmeni zahtev">
                                                        <i class="fas fa-edit"></i> Izmeni zahtev
                                                    </a>
                                                  </li>
                                                  <li>
                                                    <form action="{{ route('radnik-zahtev.destroy', $zahtev->ID) }}" method="post" id="form-obrisi-zahtev">
                                                        @method('DELETE')
                                                        @csrf
                                                        <button
                                                            onclick="return potvrdiBrisanje()"
                                                            data-bs-toggle="tooltip" data-bs-original-title="Obriši zahtev"
                                                            class="dropdown-item">
                                                            <i class="fas fa-trash text-danger"></i>  Obriši zahtev
                                                        </button>
                                                    </form>
                                                  </li>
                                                  <li><hr class="dropdown-divider"></li>
                                                  <form action="{{route('radnik-zahtev-status', $zahtev->ID)}}" method="post" id="form-status">
                                                    @method('PATCH')
                                                    @csrf
                                                    <li>
                                                        <button
                                                            onclick="return potvrdiStatus('Da li ste sigurni da želite da odobrite zahtev?')"
                                                            data-bs-toggle="tooltip" data-bs-original-title="Odobri zahtev" name="status" value="1"
                                                            class="dropdown-item">
                                                            <i class="fa fa-thumbs-o-up text-success"></i> Odobri zahtev
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button
                                                            onclick="return potvrdiStatus('Da li ste sigurni da želite da odbijete zahtev?')"
                                                            data-bs-toggle="tooltip" data-bs-original-title="Odbij zahtev" name="status" value="2"
                                                            class="dropdown-item">
                                                            <i class="fa fa-thumbs-o-down text-danger"></i> Odbij zahtev
                                                        </button>
                                                    </li>
                                                </form>
                                                </ul>
                                            </div> --}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.footers.auth.footer')
    </div>
@endsection

@push('js')
    {{-- <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
    <script src="/assets/js/plugins/datatables.js"></script> --}}

    <script>
        const datatableBasic = new simpleDatatables.DataTable("#datatable-basic", {
            searchable: true,
            fixedHeight: true,
            columns: [{
                select: [6],
                sortable: false
            }],
            labels: {
            placeholder: "Pretraga...",
            perPage: "{select} zahteva po stranici",
            noRows: "Nisu pronađeni podaci",
            info: "Prikazujem {start} do {end} od {rows} zahteva"
          },
        });

        function potvrdiStatus(poruka)
        {
            if(confirm(poruka) === true){
                document.getElementById('#form-status').submit();
            }else{
                return false;
            }
        }

        function potvrdiBrisanje()
        {
            if(confirm('Da li ste sigurni da želite da obrišete zahtev?') === true){
                document.getElementById('#form-obrisi-zahtev').submit();
            }else{
                return false;
            }
        }

    </script>
@endpush
