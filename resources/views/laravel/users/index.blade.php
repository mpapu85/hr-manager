@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-main navbar-expand-lg  px-0 mx-4 shadow-none border-radius-xl z-index-sticky " id="navbarBlur"
        data-scroll="false">
        <div class="container-fluid py-1 px-3">
            @include('layouts.navbars.auth.topnav', ['title' => 'Pregled korisnika'])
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
                        <h5 class="mb-0">Pregled radnika</h5>
                        <div class="col-sm-12 col-12 col-md-6 col-lg-6 col-xl-6" >
                            {{-- <div class="ms-auto my-auto mt-lg-0 mt-4"> --}}
                                <form action="{{route('radnik-management')}}" method="get" id="pretraga">
                                    <div class="ms-auto my-auto">
                                        <div class="row">
                                            <div class="col-sm-8 col-8 col-md-6 col-lg-6 col-xl-6" >
                                                <label class="form-label mt-4">Poslovnica</label>
                                                <select class="form-control" name="poslovnica" id="poslovnica" onchange="pretrazi()" >
                                                    <option value="" selected>Sve poslovnice</option>
                                                    @foreach ($poslovnice as $data)
                                                        <option
                                                            value="{{ $data->ID }}"{{ old('poslovnica', $data->ID) === $podaci['poslovnica'] ? 'selected' : '' }}>{{ $data->SEDISTE }}</option>
                                                    @endforeach

                                                </select>
                                            </div>
                                            <div class="col-sm-8 col-8 col-md-6 col-lg-6 col-xl-6">
                                                <label class="form-label mt-4">Odeljenje</label>
                                                <select class="form-control" name="idodeljenje" id="odeljenje" onchange="pretrazi()">
                                                    <option value="" selected>Sva odeljenja</option>
                                                    @foreach ($odeljenja as $data)
                                                        <option
                                                            value="{{$data->IDODELJENJA}}"{{old('idodeljenje', $data->IDODELJENJA) === $podaci['idodeljenje'] ? 'selected' : ''}}>{{svakaRecMalaSlova($data->NAZIV)}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                            {{-- </div> --}}
                        </div>

                    </div>
                    <div class="px-4" id="alert">
                        @include('components.alert')
                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="datatable-profili">
                            <thead class="thead-light">
                                <tr>
                                    {{-- <th class="text-sm text-secondary text-xxs font-weight-bolder opacity-7">
                                        Slika
                                    </th> --}}
                                    <th class="text-sm text-secondary text-xxs font-weight-bolder opacity-7">
                                        Prezime i Ime
                                    </th>
                                    <th class="text-sm text-secondary text-xxs font-weight-bolder opacity-7">
                                        Poslovnica
                                    </th>
                                    <th class="text-sm text-secondary text-xxs font-weight-bolder opacity-7">
                                        Odeljenje
                                    </th>
                                    <th class="text-sm text-secondary text-xxs font-weight-bolder opacity-7">
                                        Primljen
                                    </th>
                                    <th class="text-sm text-secondary text-xxs font-weight-bolder opacity-7">
                                        Status
                                    </th>
                                    <th class="text-sm text-secondary text-xxs font-weight-bolder opacity-7">
                                        Akcija
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @foreach ($radnici as $korisnik) --}}
                                @foreach ($radnici as $radnik)
                                    {{-- @if (!empty($korisnik->radnik))
                                        <tr>
                                            <td class="text-sm font-weight-normal">
                                                <span class="my-2 text-xs">
                                                    <img style="height: 50px !important"
                                                        src="{{ $korisnik->radnik->avatarUrl($korisnik->radnik->SIFRA_RADNIKA) }}" alt="#"
                                                        class="border-radius-lg shadow-sm w-auto">
                                                </span>
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                {{ svakaRecPocetnoVelikoSlovo($korisnik->radnik->RADNIK) }}
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                {{ svakaRecMalaSlova($korisnik->radnik->poslovnica->SEDISTE) }}</td>
                                            <td class="text-sm font-weight-normal">
                                                {{ svakaRecMalaSlova($korisnik->radnik->odeljenje->NAZIV) }}</td>
                                            <td class="text-sm font-weight-normal">
                                                {{ $korisnik->radnik->datumZaposlenja() }}</td>
                                            <td class="text-sm font-weight-normal">
                                                @if ($korisnik->radnik->aktivan())
                                                    <span class="badge bg-gradient-success">Aktivan</span>
                                                @else
                                                    <span class="badge bg-gradient-danger">Neaktivan</span>
                                                @endif
                                            </td>
                                            <td class="text-sm" style="width: 5%">
                                                <span class="d-flex">
                                                    @can('manage-users', $korisnik->radnik)
                                                        <a href="{{ route('profil-info', $korisnik->radnik->SIFRA_RADNIKA) }}"
                                                            class="me-3" data-bs-toggle="tooltip"
                                                            data-bs-original-title="Profil radnika">
                                                            <i class="fa fa-user text-secondary"></i>
                                                        </a>
                                                    @endcan
                                                </span>
                                            </td>
                                        </tr>
                                    @endif --}}
                                    <tr>
                                        {{-- <td class="text-sm font-weight-normal">
                                            <span class="my-2 text-xs">
                                                <img style="height: 50px !important"
                                                    src="{{ $radnik->avatarUrl($radnik->SIFRA_RADNIKA) }}" alt="#"
                                                    class="border-radius-lg shadow-sm w-auto">
                                            </span>
                                        </td> --}}
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex px-2 py-1">
                                                {{-- <div>
                                                    <img class="avatar avatar-sm me-3"
                                                        src="{{ $radnik->avatarUrl($radnik->SIFRA_RADNIKA) }}" alt="#"
                                                        class="border-radius-lg shadow-sm w-auto">
                                                </div> --}}
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="mb-0 text-sm">{{ svakaRecPocetnoVelikoSlovo($radnik->RADNIK) }}</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            {{ svakaRecMalaSlova($radnik->poslovnica->SEDISTE) }}</td>
                                        <td class="text-sm font-weight-normal">
                                            {{ svakaRecMalaSlova($radnik->odeljenje->NAZIV) }}</td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $radnik->datumZaposlenja() }}</td>
                                        <td class="text-sm font-weight-normal">
                                            @if ($radnik->aktivan())
                                                <span class="badge bg-gradient-success">Aktivan</span>
                                            @else
                                                <span class="badge bg-gradient-danger">Neaktivan</span>
                                            @endif
                                        </td>
                                        <td class="text-sm" style="width: 5%">
                                            <span class="d-flex">
                                                @can('manage-users', $radnik)
                                                    <a href="{{ route('profil-info', $radnik->SIFRA_RADNIKA) }}"
                                                        class="me-3" data-bs-toggle="tooltip"
                                                        data-bs-original-title="Profil radnika">
                                                        <i class="fa fa-user text-secondary"></i>
                                                    </a>
                                                    @php
                                                    $action = 'odgovorno-lice.create';
                                                        if(isset($radnik->odgovornoLice))
                                                        {
                                                            $action = 'odgovorno-lice.edit';
                                                        }
                                                    @endphp
                                                    <a href="{{ route($action, $radnik->SIFRA_RADNIKA) }}"
                                                        class="me-3" data-bs-toggle="tooltip"
                                                        data-bs-original-title="Odgovorna lica">
                                                        <i class="fa fa-cog text-secondary"></i>
                                                    </a>
                                                @endcan
                                            </span>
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
        function pretrazi()
        {
            const forma = document.getElementById('pretraga');
            forma.submit();
        }

        const datatableRadnici = new simpleDatatables.DataTable("#datatable-profili", {
            searchable: true,
            fixedHeight: true,
            perPage: 5,
            columns: [
                {
                    // select: [0],
                    // sortable: false
                },
                {
                    select: [4],
                    sortable: false
                },
                {
                    select: [5],
                    sortable: false
                }
            ],
            labels: {
                placeholder: "Pretraga...",
                perPage: "{select} radnika po stranici",
                noRows: "Nisu pronađeni podaci",
                info: "Prikazujem {start} do {end} od {rows} radnika"
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const choicesPoslovnica = new Choices('#poslovnica', {
                placeholder: true,
                searchPlaceholderValue: "Pretraži",
                itemSelectText: 'Klinkni da odabereš',
                searchFields: ['label', 'value'],
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const choicesOdeljenje = new Choices('#odeljenje', {
                placeholder: true,
                searchPlaceholderValue: "Pretraži",
                itemSelectText: 'Klinkni da odabereš',
                searchFields: ['label', 'value'],
            });
        });

    </script>
@endpush
