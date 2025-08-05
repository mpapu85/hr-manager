@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-main navbar-expand-lg  px-0 mx-4 shadow-none border-radius-xl z-index-sticky " id="navbarBlur"
        data-scroll="false">
        <div class="container-fluid py-1 px-3">
            @include('layouts.navbars.auth.topnav', ['title' => 'Dokumenti'])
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
                        <h5 class="mb-0">Pregled platnih i PPPO lista</h5>
                            <a href="{{ route('profil-info', $sifra_radnika) }}" class="btn btn-light btn-sm float-end mb-0">Nazad</a>
                    </div>
                    <div class="px-4" id="alert">
                        @include('components.alert')
                    </div>
                    @if (!empty($platniListici))
                        <div class="table-responsive">
                            <table class="table table-flush mb-5" id="datatables-plata">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"
                                            >
                                            Platne liste
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"style="width: 10%">
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($platniListici as $listic)
                                        <tr>
                                            <td class="text-sm font-weight-normal" style="width: 90%">
                                                {{ $listic }}</td>
                                            <td class="text-sm font-weight-normal">
                                                <span class="d-flex">
                                                    <form action="{{ route('profil-dokument-download', $listic) }}" method="post" >
                                                        @csrf
                                                        <input type="hidden" name="sifra_radnika" value="{{$sifra_radnika}}">
                                                        <input type="hidden" name="tip" value="{{'liste'}}">
                                                        <button
                                                            data-bs-toggle="tooltip" data-bs-original-title="Preuzmi platnu listu"
                                                            class="border-0 bg-white me-3">
                                                            <i class="fas fa-download text-secondary"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('profil-dokument-preview', $listic) }}" method="post" >
                                                        @csrf
                                                        <input type="hidden" name="sifra_radnika" value="{{$sifra_radnika}}">
                                                        <input type="hidden" name="tip" value="{{'liste'}}">
                                                        <button
                                                            data-bs-toggle="tooltip" data-bs-original-title="Pogledaj platnu listu"
                                                            class="border-0 bg-white me-3" target="_blank">
                                                            <i class="fa fa-eye text-secondary"></i>
                                                        </button>
                                                    </form>
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="card-body">
                            <div class="alert alert-primary px-1 py-1" style="color: white" role="alert">
                                Nema platnih lista za preuzimanje
                            </div>
                        </div>
                    @endif
                    @if (!empty($porezListici))
                        <div class="table-responsive">
                            <table class="table table-flush mb-5" id="datatables-pppo">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            PPPO liste
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"
                                            style="width: 10%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($porezListici as $listic)
                                        <tr>
                                            <td class="text-sm font-weight-normal" style="width: 90%">
                                                {{ $listic }}</td>
                                            <td class="text-sm font-weight-normal">
                                                <span class="d-flex">
                                                    <form action="{{ route('profil-dokument-download', $listic) }}" method="post" >
                                                        @csrf
                                                        <input type="hidden" name="sifra_radnika" value="{{$sifra_radnika}}">
                                                        <input type="hidden" name="tip" value="{{'PPPO'}}">
                                                        <button
                                                            data-bs-toggle="tooltip" data-bs-original-title="Preuzmi pppo listu"
                                                            class="border-0 bg-white me-3">
                                                            <i class="fas fa-download text-secondary"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('profil-dokument-preview', $listic) }}" method="post" >
                                                        @csrf
                                                        <input type="hidden" name="sifra_radnika" value="{{$sifra_radnika}}">
                                                        <input type="hidden" name="tip" value="{{'PPPO'}}">
                                                        <button
                                                            data-bs-toggle="tooltip" data-bs-original-title="Pogledaj pppo listu"
                                                            class="border-0 bg-white me-3" target="_blank">
                                                            <i class="fa fa-eye text-secondary"></i>
                                                        </button>
                                                    </form>
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="card-body">
                            <div class="alert alert-primary px-1 py-1" style="color: white" role="alert">
                                Nema PPPO lista za preuzimanje
                            </div>
                        </div>
                    @endif
                    @if (!empty($resenja))
                    <div class="table-responsive">
                        <table class="table table-flush mb-5" id="datatables-resenja">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Rešenja za godišnje odmore
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"
                                        style="width: 10%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($resenja as $listic)
                                    <tr>
                                        <td class="text-sm font-weight-normal" style="width: 90%">
                                            {{ $listic }}</td>
                                        <td class="text-sm font-weight-normal">
                                            <span class="d-flex">
                                                <form action="{{ route('profil-dokument-download', $listic) }}" method="post" >
                                                    @csrf
                                                    <input type="hidden" name="sifra_radnika" value="{{$sifra_radnika}}">
                                                    <input type="hidden" name="tip" value="{{'resenja'}}">
                                                    <button
                                                        data-bs-toggle="tooltip" data-bs-original-title="Preuzmi pppo listu"
                                                        class="border-0 bg-white me-3">
                                                        <i class="fas fa-download text-secondary"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('profil-dokument-preview', $listic) }}" method="post" >
                                                    @csrf
                                                    <input type="hidden" name="sifra_radnika" value="{{$sifra_radnika}}">
                                                    <input type="hidden" name="tip" value="{{'resenja'}}">
                                                    <button
                                                        data-bs-toggle="tooltip" data-bs-original-title="Pogledaj pppo listu"
                                                        class="border-0 bg-white me-3" target="_blank">
                                                        <i class="fa fa-eye text-secondary"></i>
                                                    </button>
                                                </form>
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="card-body">
                        <div class="alert alert-primary px-1 py-1" style="color: white" role="alert">
                            Nema rešenja za preuzimanje
                        </div>
                    </div>
                @endif

                </div>
            </div>
        </div>
        @include('layouts.footers.auth.footer')
    </div>
@endsection

@push('js')
    <script>
        const dataTableDokumenti = new simpleDatatables.DataTable("#datatables-plata", {
            searchable: false,
            fixedHeight: false,
            perPage: 5,
            perPageSelect: [5,10,25,25],
            columns: [{
                select: [1],
                sortable: false
            }],
            labels: {
                placeholder: "Pretraga...",
                perPage: "{select} stavke po stranici",
                noRows: "Nisu pronađeni podaci",
                info: "Prikazujem {start} do {end} od {rows} liste"
            },
        });

        const dataTableBilans = new simpleDatatables.DataTable("#datatables-pppo", {
            searchable: false,
            fixedHeight: false,
            perPage: 5,
            perPageSelect: [5,10,25,25],
            columns: [{
                select: [1],
                sortable: false
            }],
            labels: {
                placeholder: "Pretraga...",
                perPage: "{select} stavke po stranici",
                noRows: "Nisu pronađeni podaci",
                info: "Prikazujem {start} do {end} od {rows} stavke"
            },
        });

        const dataTableResenja = new simpleDatatables.DataTable("#datatables-resenja", {
            searchable: false,
            fixedHeight: false,
            perPage: 5,
            perPageSelect: [5,10,25,25],
            columns: [{
                select: [1],
                sortable: false
            }],
            labels: {
                placeholder: "Pretraga...",
                perPage: "{select} stavke po stranici",
                noRows: "Nisu pronađeni podaci",
                info: "Prikazujem {start} do {end} od {rows} stavke"
            },
        });
    </script>
@endpush
