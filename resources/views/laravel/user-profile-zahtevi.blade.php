@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-main navbar-expand-lg  px-0 mx-4 shadow-none border-radius-xl z-index-sticky " id="navbarBlur"
        data-scroll="false">
        <div class="container-fluid py-1 px-3">
            @include('layouts.navbars.auth.topnav', ['title' => 'Istorija godišnjih odmora'])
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
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="mb-0">Pregled podnetih zahteva za godišnji odmor</h5>
                            <a href="{{ route('profil-info', $sifra_radnika) }}" class="btn btn-light btn-sm float-end mb-0">Nazad</a>
                    </div>
                    <div class="px-4" id="alert">
                        @include('components.alert')
                    </div>
                    <div class="table-responsive">
                        {{-- <div class="row">
                            <div class="col-lg-4 col-md-2 ms-2">
                                <label class="form-label mt-4">Vrsta odsustva</label>
                                <select class="form-control" name="godina_obracuna_istorija"
                                    id="godina_obracuna_istorija" onchange="istorijaZaPeriod()">
                                    <option value="" selected>Sva odsustva</option>
                                    @foreach ($godineObracuna as $godina)
                                        <option value="{{ $godina }}"
                                            {{ old('godina_obracuna') == $godina ? 'selected' : '' }}>
                                            {{ $godina }}</option>
                                    @endforeach
                                </select>
                                <button>trazi</button>
                            </div>
                        </div> --}}
                        <table class="table table-flush" id="datatables-istorija">
                            <thead class="thead-light">
                                <tr>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Datum
                                    </th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Odsustvo
                                    </th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Opis
                                    </th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Broj dana
                                    </th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Status
                                    </th>
                                    {{-- <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Period
                                    </th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($zahtevi as $zahtev)
                                    <tr>
                                        <td class="text-sm font-weight-normal">
                                            {{ $zahtev->OD_DATUMA->format('d.m.Y') }} do
                                            {{ $zahtev->DO_DATUMA->format('d.m.Y') }}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $zahtev->GODINA_OBRACUNA }}</td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $zahtev->RALOG ?? '-' }}</td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $zahtev->BROJ_DANA }} dana
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @if ($zahtev->naCekanju())
                                                <span class="badge bg-gradient-info">Na čekanju</span>
                                            @elseif ($zahtev->odobren())
                                                <span class="badge bg-gradient-success">Odobren</span>
                                            @elseif ($zahtev->odbijen())
                                                <span class="badge bg-gradient-danger">Odbijen</span>
                                            @endif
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
    <script>
        const dataTableBilans = new simpleDatatables.DataTable("#datatables-istorija", {
            searchable: true,
            fixedHeight: false,
            columns: [
                {
                    select: 0,
                    searchable: false,
                    sortable: false,
                },
                {
                    select: 1,
                    searchable: true,
                    sortable: true,
                },
                {
                    select: 2,
                    searchable: false,
                    sortable: false,
                },
                {
                    select: 3,
                    searchable: false,
                    sortable: true,
                },
            ],
            labels: {
                placeholder: "Pretraga...",
                perPage: "{select} stavke po stranici",
                noRows: "Nisu pronađeni podaci",
                info: "Prikazujem {start} do {end} od {rows} stavke"
            },
        });
    </script>
@endpush
