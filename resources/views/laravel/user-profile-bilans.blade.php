@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-main navbar-expand-lg  px-0 mx-4 shadow-none border-radius-xl z-index-sticky " id="navbarBlur"
        data-scroll="false">
        <div class="container-fluid py-1 px-3">
            @include('layouts.navbars.auth.topnav', ['title' => 'Bilans godišnjih odmora'])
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
                    <li class="nav-item px-3 d-flex align-items-center">
                        <a href="javascript:;" class="nav-link text-white p-0">
                            <i class="fa fa-cog fixed-plugin-button-nav cursor-pointer"></i>
                        </a>
                    </li>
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
                        <h5 class="mb-0">Pregled bilansa godišnjih odmora</h5>
                            <a href="{{ route('profil-info', $sifra_radnika) }}" class="btn btn-light btn-sm float-end mb-0">Nazad</a>
                    </div>
                    <div class="px-4" id="alert">
                        @include('components.alert')
                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="datatable-bilans">
                            <thead class="thead-light">
                                <tr>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Godina
                                    </th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Raspoloživo
                                    </th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Zatraženo
                                    </th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Preostalo
                                    </th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Period
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($obracuni as $obracun)
                                    <tr>
                                        <td class="text-sm font-weight-normal">
                                            {{ $obracun->GODINA }}</td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $obracun->RASPOLOZIVO_DANA }} dana</td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $obracun->BROJ_KORISCENIH_DANA }} dana</td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $obracun->BROJ_PREOSTALIH_DANA }} dana</td>
                                        <td class="text-sm font-weight-normal">
                                            <?php
                                            $pocetak = \Carbon\Carbon::parse($obracun->GODINA . '-01-01')->startOfYear();
                                            $kraj = \Carbon\Carbon::parse($pocetak)
                                                ->addYear()
                                                ->addMonth(5);
                                            $period = $pocetak->format('d.m.Y') . ' od ' . $kraj->format('d.m.Y');
                                            ?>
                                            {{ $period }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{-- <div class="table-responsive">
                        <table class="table table-flush" id="datatable-basic">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Naziv
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Opis
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Datum Kreiranja
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Akcija
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($roles as $role)
                                    <tr>
                                        <td class="text-sm font-weight-normal">{{ $role->NAZIV }}</td>
                                        <td class="text-sm font-weight-normal">{{ $role->OPIS }}</td>
                                        <td class="text-sm font-weight-normal">{{ $role->CREATED_AT->format('d.m.Y H:m:s') }}</td>
                                        <td class="text-sm">
                                            <span class="d-flex">
                                                @can('manage-users', auth()->user())
                                                    <a href="{{ route('role-edit', $role->ID) }}" class="me-3"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Izmeni pravo">
                                                        <i class="fas fa-user-edit text-secondary"></i>
                                                    </a>
                                                    @if (!config('app.is_demo'))
                                                        <form action="{{ route('role-destroy', $role->ID) }}" method="post">
                                                            @csrf
                                                            <button
                                                                onclick="confirm('Da li ste sigurni da želite da obrišete pravo?') || event.stopImmediatePropagation()"
                                                                data-bs-toggle="tooltip" data-bs-original-title="Obriši pravo"
                                                                class="border-0 bg-white">
                                                                <i class="fas fa-trash text-secondary"></i>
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
                    </div> --}}
                </div>
            </div>
        </div>
        @include('layouts.footers.auth.footer')
    </div>
@endsection

@push('js')
    <script>
        const dataTableBilans = new simpleDatatables.DataTable("#datatable-bilans", {
            searchable: false,
            fixedHeight: false,
            perPageSelect: false,
            columns: [{
                select: [4],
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
