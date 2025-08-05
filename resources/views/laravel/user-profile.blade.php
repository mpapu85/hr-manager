@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl ">
        <div class="container-fluid py-1 px-3">
            @include('layouts.navbars.auth.topnav', ['title' => 'Podaci o radniku'])

            <div class="sidenav-toggler sidenav-toggler-inner d-xl-block d-none me-auto">
                <a href="javascript:;" class="nav-link text-body p-0">
                    <div class="sidenav-toggler-inner">
                        <i class="sidenav-toggler-line bg-white"></i>
                        <i class="sidenav-toggler-line bg-white"></i>
                        <i class="sidenav-toggler-line bg-white"></i>
                    </div>
                </a>
            </div>
            <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                <div class="ms-md-auto pe-md-3 d-flex align-items-center">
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
        </div>
    </nav>
    <div class="container-fluid my-5 py-2">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-11 mt-lg-0 mt-4">
                <!-- Card Profile -->
                <div class="card card-body" id="profile">
                    <div class="row justify-content-center align-items-center">
                        <div class="col-sm-auto col-4">
                            <div class="avatar avatar-xl position-relative">
                                <div>
                                    @can('manage-users', auth()->user())
                                    <label for="file-input"
                                        class="btn btn-sm btn-icon-only bg-gradient-light position-absolute bottom-0 end-0 mb-n2 me-n2">
                                        <i class="fa fa-pen top-0" data-bs-toggle="tooltip" data-bs-placement="top"
                                            title="" aria-hidden="true" data-bs-original-title="Izmeni Sliku"
                                            aria-label="Izmeni Sliku"></i>
                                        <span class="sr-only">Izmeni Sliku</span>
                                    </label>
                                    @endcan

                                    <span class="h-12 w-12 rounded-full overflow-hidden bg-gray-100" id="imageChange">
                                        <img src="{{ $radnik->avatarUrl($radnik->SIFRA_RADNIKA) }}" alt="bruce"
                                        {{-- <img src="{{ asset('avatars/'.$radnik->SIFRA_RADNIKA.'.jpg') }}" alt="xxx" --}}
                                            class="w-100 border-radius-lg shadow-sm">
                                    </span>
                                    @can('manage-users', auth()->user())
                                        <form action="{{route('profil-upload-image')}}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="sifra_radnika" value="{{$radnik->SIFRA_RADNIKA}}">
                                            <input type="file" name="avatar" id="file-input" accept=".jpg" class="d-none" onchange="this.form.submit()">
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-auto col-8 my-auto">
                            <div class="h-100">
                                <h5 class="mb-1 font-weight-bolder">
                                    {{ svakaRecPocetnoVelikoSlovo($radnik->RADNIK) }}
                                    {{-- {{ $radnik->RADNIK }} --}}
                                </h5>

                                <p class="mb-0 font-weight-bold text-sm">
                                    {{ svakaRecMalaSlova($radnik->LICNI_MAIL) }}
                                </p>
                            </div>
                        </div>
                        <div class="col-auto ms-auto my-auto mt-lg-0 mt-4 mobile-korekcija">
                            <div class="ms-auto my-auto">
                                @if ($aktivan)
                                    <a class="btn bg-gradient-success btn-sm mb-0" href="{{route('radnik-zahtev.create', $radnik->SIFRA_RADNIKA)}}">Podnesi zahtev</a>
                                @endif
                                <a class="btn bg-gradient-primary btn-sm mb-0" href="{{route('profil-dokumenti', $radnik->SIFRA_RADNIKA)}}">Dokumenti</a>
                                <a class="btn bg-gradient-primary btn-sm mb-0" href="{{route('profil-zahtevi', $radnik->SIFRA_RADNIKA)}}">Zahtevi</a>
                                <a class="btn bg-gradient-primary btn-sm mb-0" href="{{route('profil-istorija', $radnik->SIFRA_RADNIKA)}}">Istorija</a>
                            </div>
                            @can('manage-users', auth()->user())
                                <form action="{{route('profil-lozinka-reset', $radnik->SIFRA_RADNIKA)}}" method="post">
                                    @method('patch')
                                    @csrf
                                    <button for="reset-password"
                                        class="btn btn-sm btn-icon-only bg-gradient-light position-absolute bottom-0 end-0 mb-n2 me-n2" type="submit">
                                        <i class="fa fa-lock top-0" data-bs-toggle="tooltip" data-bs-placement="top"
                                            title="" aria-hidden="true" data-bs-original-title="Resetuj Lozinku"
                                            aria-label="Resetuj Lozinku"></i>
                                        {{-- <span class="sr-only">Resetuj lozinku</span> --}}
                                    </button>
                                </form>
                            @endcan
                        </div>

                        {{-- <div class="col-lg-4 col-md-4 my-sm-auto ms-sm-auto me-sm-0 mx-auto mt-3">
                            <div class="d-flex justify-content-end mb-3">
                                <div class="dropdown">
                                    <button class="btn bg-gradient-dark btn-sm float-end mb-0 dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                        Akcija
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                      <li>
                                        <a class="dropdown-item" href="{{route('radnik-zahtev.create', $radnik->SIFRA_RADNIKA)}}">Zahtev za odsustvo</a>

                                      <li>
                                        <a class="dropdown-item" href="{{route('profil-dokumenti', $radnik->SIFRA_RADNIKA)}}">Dokumenti</a>
                                      </li>
                                      <li>
                                        <a class="dropdown-item" href="{{route('profil-istorija', $radnik->SIFRA_RADNIKA)}}">Istorija</a>

                                      </li>
                                    </ul>
                                  </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
                {{-- <div id="alert" class="pt-4"> --}}
                <div id="alert" >
                    @include('components.alert')
                </div>

                <div class="row mt-3">
                    <div class="col-12 col-md-6 col-xl-6 mt-md-0 mt-2">
                        <div class="card h-100">
                            <div class="card-header pb-0 p-3">
                                <h6 class="mb-0">Osnovne informacije</h6>
                            </div>
                            <div class="card-body p-3">
                                <hr class="horizontal bg-secondary my-2">
                                <ul class="list-group">
                                    <li class="list-group-item border-0 ps-0 pt-0 text-sm"><strong
                                        class="text-dark">Prezime i ime:</strong> &nbsp; {{ prvaRecVelikoSlovo($radnik->PREZIME) }} {{ prvaRecVelikoSlovo($radnik->IME) }}</li>
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">Mobilni:</strong> &nbsp; {{ $radnik->MOBILNI }}</li>
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">Email:</strong> &nbsp; {{ svakaRecMalaSlova($radnik->LICNI_MAIL) }}</li>
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">Adresa:</strong> &nbsp; {{ svakaRecPocetnoVelikoSlovo($radnik->ADRESA) }} {{$radnik->KUCNIBR}}</li>
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">Grad:</strong> &nbsp; {{ $radnik->mesto->NAZIV_NASELJA }}</li>
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">Opština:</strong> &nbsp; {{ $radnik->opstina->IME_OPSTINE }} </li>
                                    {{-- <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">PTT:</strong> &nbsp; {{ $radnik->POSTBROJ }}</li> --}}
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                            class="text-dark">Država:</strong> &nbsp; {{ $radnik->drzava->NAZIV_ZEMLJE }}</li>
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">Datum rođenja:</strong> &nbsp; {{ $radnik->DATUM_RODJENJA->format('d.m.Y') }}</li>
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">Pol:</strong> &nbsp; {{ $radnik->POL === 'Z' ? 'Žensko' : 'Muško' }}</li>
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">Lična karta:</strong> &nbsp; {{ $radnik->BRLK }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-xl-6 mt-md-0 mt-4">
                        <div class="card h-100">
                            <div class="card-header pb-0 p-3">
                                <div class="row">
                                    <div class="col-md-8 d-flex align-items-center">
                                        <h6 class="mb-0">Posao</h6>
                                    </div>
                                    {{-- <div class="col-md-4 text-end">
                                        <a href="javascript:;">
                                            <i class="fas fa-user-edit text-secondary text-sm" data-bs-toggle="tooltip"
                                                data-bs-placement="top" title="Edit Profile"></i>
                                        </a>
                                    </div> --}}
                                </div>
                            </div>
                            <div class="card-body p-3">
                                <hr class="horizontal bg-secondary my-2">
                                {{-- <p class="text-sm">test</p> --}}
                                <ul class="list-group">
                                    <li class="list-group-item border-0 ps-0 pt-0 text-sm"><strong
                                        class="text-dark">Sektor:</strong> &nbsp; {{ $radnik->poslovnica->SEDISTE }}</li>
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">Odeljenje:</strong> &nbsp; {{ svakaRecMalaSlova($radnik->odeljenje->NAZIV) }}</li>
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">Datum zapošljavanja:</strong> &nbsp; {{ $radnik->datumZaposlenja() }}</li>
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">Status zaposlenog:</strong> &nbsp;  <span class="badge bg-gradient-{{ $radnik->superAdmin() || $radnik->aktivan() ? 'success' : 'warning' }}">
                                            {{ $radnik->superAdmin()  ? 'ADMINISTRATOR' : ($radnik->aktivan() ? 'Aktivan' : 'Neaktivan') }}</span></li>
                                    <li class="list-group-item border-0 ps-0 text-sm"><strong
                                        class="text-dark">Tip zaposlenja:</strong> &nbsp; {{ $radnik->aktivan() ? $radnik->tipZaposlenja() : '' }}</li>
                                    {{-- <li class="list-group-item border-0 ps-0 pb-0">
                                        <strong class="text-dark text-sm">Social:</strong> &nbsp;
                                        <a class="btn btn-facebook btn-simple mb-0 ps-1 pe-2 py-0" href="javascript:;">
                                            <i class="fab fa-facebook fa-lg"></i>
                                        </a>
                                        <a class="btn btn-twitter btn-simple mb-0 ps-1 pe-2 py-0" href="javascript:;">
                                            <i class="fab fa-twitter fa-lg"></i>
                                        </a>
                                        <a class="btn btn-instagram btn-simple mb-0 ps-1 pe-2 py-0" href="javascript:;">
                                            <i class="fab fa-instagram fa-lg"></i>
                                        </a>
                                    </li> --}}
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12 col-xl-6 mt-xl-0 mt-4">
                        <div class="card h-100">
                            <div class="card-header pb-0 p-3">
                                <div class="row">
                                    <div class="col-md-8 d-flex align-items-center">
                                        <h6 class="mb-0">Radno iskustvo</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-3">
                                <hr class="horizontal bg-secondary my-2">
                                <div class="table-responsive">
                                    <table class="table table-flush mb-1" id="datatable-radno_iskustvo">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Firma
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Datum od
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Datum do
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    ukupno staz
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($radnickaKnjizica as $data)
                                                <tr>
                                                    <td class="text-sm font-weight-normal" style="width: 40%">
                                                        {{ $data->PREDUZECE != '' ? $data->PREDUZECE : '-' }}</td>
                                                    <td class="text-sm font-weight-normal" style="width: 15%">
                                                        {{ $data->DATUM1 ? $data->DATUM1->format('d.m.Y') : '' }}
                                                    </td>
                                                    <td class="text-sm font-weight-normal" style="width: 15%">
                                                        {{ $data->DATUM2 ? $data->DATUM2->format('d.m.Y') : '' }}
                                                    </td>
                                                    <td class="text-sm font-weight-normal" style="width: 30%">
                                                        <span
                                                            class="badge bg-gradient-success">{{ $data->GODINA . ' godine, ' . $data->MESECI . ' meseci, ' . $data->DANA . ' dana.' }}</span>

                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-6 mt-xl-0 mt-4">
                        <div class="card h-100">
                            <div class="card-header pb-0 p-3">
                                <div class="row">
                                    <div class="col-md-8 d-flex align-items-center">
                                        <h6 class="mb-0">Bilans godišnjih</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-3">
                                <hr class="horizontal bg-secondary my-2">
                                <div class="table-responsive">
                                    <table class="table table-flush mb-1" id="datatable-bilans">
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
                            </div>
                        </div>
                    </div>




                </div>

                {{-- <div class="row">
                    <div class="col-lg-6 col-sm-12 mt-lg-0 mt-4">
                        <!-- Card Osnovne Informacije -->
                        <div class="card mt-4" id="osnovne-info">
                            <div class="card-header">
                                <h5>Osnovne informacije</h5>
                            </div>
                            <div class="card-body pt-0">

                                <div class="row">
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Prezime</label>
                                        <div class="input-group">
                                            <input id="prezime" name="prezime" class="form-control" type="text"
                                                value="{{ upFirst(utf8_konverter($radnik->PREZIME)) }}" placeholder=""
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Ime</label>
                                        <div class="input-group">
                                            <input id="ime" name="ime" class="form-control" type="text"
                                                value="{{ upFirst(utf8_konverter($radnik->IME)) }}" placeholder="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Id</label>
                                        <div class="input-group">
                                            <input name="sifra_radnika" id="sifra_radnika" class="form-control" type="text"
                                                value="{{ $radnik->SIFRA_RADNIKA }}" placeholder="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Email</label>
                                        <div class="input-group">
                                            <input id="confirmation" name="email" class="form-control" type="email"
                                                value="{{ $radnik->LICNI_MAIL }}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Adresa</label>
                                        <div class="input-group">
                                            <input id="prezime" name="prezime" class="form-control" type="text"
                                                value="{{ upFirst(utf8_konverter($radnik->ADRESA)) }}" placeholder="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Grad</label>
                                        <div class="input-group">
                                            <input id="prezime" name="prezime" class="form-control" type="text"
                                                value="{{ upFirst(utf8_konverter($radnik->mesto->NAZIV_NASELJA)) }}"
                                                placeholder="" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 col-sm-8">
                                        <label class="form-label">Opština</label>
                                        <div class="input-group">
                                            <input id="prezime" name="prezime" class="form-control" type="text"
                                                value="{{ upFirst(utf8_konverter($radnik->opstina?->IME_OPSTINE)) }}"
                                                placeholder="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-sm-4">
                                        <label class="form-label">PTT</label>
                                        <div class="input-group">
                                            <input id="ime" name="ime" class="form-control" type="text"
                                                value="{{ $radnik->POSTBROJ }}" placeholder="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Država</label>
                                        <div class="input-group">
                                            <input id="ime" name="ime" class="form-control" type="text"
                                                value="{{ upFirst(utf8_konverter($radnik->drzava->NAZIV_ZEMLJE)) }}"
                                                placeholder="" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Datum Rođenja</label>
                                        <div class="input-group">
                                            <input id="prezime" name="prezime" class="form-control" type="date"
                                                value="{{ $radnik->DATUM_RODJENJA->format('Y-m-d') }}" placeholder="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Pol</label>
                                        <div class="input-group">
                                            <input id="ime" name="ime" class="form-control" type="text"
                                                value="{{ $radnik->POL === 'Z' ? 'Žensko' : 'Muško' }}" placeholder="" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Mobilni</label>
                                        <div class="input-group">
                                            <input id="prezime" name="prezime" class="form-control" type="text"
                                                value="{{ $radnik->MOBILNI }}" placeholder="" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card posao -->
                        <div class="card mt-4" id="posao">
                            <div class="card-header">
                                <h5>Posao</h5>
                            </div>
                            <div class="card-body pt-0">
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Sektor</label>
                                        <div class="input-group">
                                            <input id="prezime" name="prezime" class="form-control" type="text"
                                                value="{{ utf8_konverter($radnik->poslovnica->SEDISTE) }}" placeholder=""
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Odeljenje</label>
                                        <div class="input-group">
                                            <input id="ime" name="ime" class="form-control" type="text"
                                                value="{{ upFirst(utf8_konverter($radnik->odeljenje->NAZIV)) }}" placeholder=""
                                                readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Pun naziv</label>
                                        <div class="input-group">
                                            <input id="prezime" name="pun_naziv" class="form-control" type="text"
                                                value="{{ '--' }}" placeholder="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Datum zapošljavanja</label>
                                        <div class="input-group">
                                            <input id="prezime" name="prezime" class="form-control" type="text"
                                                value="{{ $radnik->datumZaposlenja() }}" placeholder="" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Status zaposlenog</label>
                                        <div class="input-group">
                                            <input id="prezime" name="prezime" class="form-control" type="text"
                                                value="{{ $radnik->aktivan() ? 'aktivan' : 'neaktivan' }}" placeholder=""
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <label class="form-label">Tip zaposlenja</label>
                                        <input id="tip_zaposlenja" name="tip_zaposlenja" class="form-control" type="text"
                                            value="{{ $radnik->aktivan() ? $radnik->tipZaposlenja() : '' }}" placeholder="" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12 mt-lg-0 mt-4">
                        <!-- Radno iskustvo -->
                        <div class="card mt-4" id="radno_iskustvo">
                            <div class="card-header">
                                <h5>Radno iskustvo</h5>
                            </div>
                            <div class="card-body pt-0">
                                <div class="table-responsive">
                                    <table class="table table-flush mb-5">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Firma
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Datum od
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Datum do
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    ukupno staz
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($radnickaKnjizica as $data)
                                                <tr>
                                                    <td class="text-sm font-weight-normal" style="width: 40%">
                                                        {{ $data->PREDUZECE != '' ? $data->PREDUZECE : '-' }}</td>
                                                    <td class="text-sm font-weight-normal" style="width: 15%">
                                                        {{ $data->DATUM1 ? $data->DATUM1->format('d.m.Y') : '' }}
                                                    </td>
                                                    <td class="text-sm font-weight-normal" style="width: 15%">
                                                        {{ $data->DATUM2 ? $data->DATUM2->format('d.m.Y') : '' }}
                                                    </td>
                                                    <td class="text-sm font-weight-normal" style="width: 30%">
                                                        <span
                                                            class="badge bg-gradient-success">{{ $data->GODINA . ' godine, ' . $data->MESECI . ' meseci, ' . $data->DANA . ' dana.' }}</span>

                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
        @include('layouts.footers.auth.footer')
    </div>
@endsection
@if (count($errors) > 0)
    <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#modal-zahtev').modal('show');
        });
    </script>
@endif

@push('js')
    {{-- <script src="../../../assets/js/plugins/choices.min.js"></script> --}}

    {{-- <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script> --}}
    {{-- <script src="/assets/js/plugins/datatables.js"></script> --}}
    <script>
        const dataTableBilans = new simpleDatatables.DataTable("#datatable-bilans", {
            searchable: false,
            sortable: false,
            fixedHeight: false,
            perPageSelect: false,
            perPage: 5,
            // columns: [{
            //     select: [4],
            //     sortable: false
            // }],
            labels: {
                placeholder: "Pretraga...",
                perPage: "{select} stavke po stranici",
                noRows: "Nisu pronađeni podaci",
                info: "Prikazujem {start} do {end} od {rows} stavke"
            },
        });

        const dataTableRadnoIskustvo = new simpleDatatables.DataTable("#datatable-radno_iskustvo", {
            searchable: false,
            sortable: false,
            fixedHeight: false,
            perPageSelect: false,
            perPage: 5,
            labels: {
                placeholder: "Pretraga...",
                perPage: "{select} stavke po stranici",
                noRows: "Nisu pronađeni podaci",
                info: "Prikazujem {start} do {end} od {rows} stavke"
            },
        });


        // if (document.getElementById('godina_obracuna').value == '') {
        //     document.getElementById('vidljiv-preostali-dani').style.display = 'none';
        // } else {
        //     document.getElementById('vidljiv-preostali-dani').style.display = 'block';
        // }

        // if (document.getElementById('calendar-range').value == '') {
        //     document.getElementById('vidljiv-odabrani-dani').style.display = 'none';
        // } else {
        //     document.getElementById('vidljiv-odabrani-dani').style.display = 'block';
        // }

        // function resetZahtev() {
        //     location.reload(true);
        // }

        // function resretujModal() {
        //     document.getElementById('vidljiv-preostali-dani').style.display = 'none';

        //     $('#modal-zahtev').on('hidden.bs.modal', function(e) {
        //         $(this)
        //             .find("input,textarea,select")
        //             .val('')
        //             .end();
        //     });
        // }



        function raspolozivoDana() {
            let godina_obracuna = document.getElementById('godina_obracuna').value;
            let sifra_radnika = document.getElementById('sifra_radnika').value;

            $.ajax({
                method: 'GET',
                url: '{{ route('raspolozivo-dana') }}',
                dataType: 'json',
                data: {
                    godina_obracuna: godina_obracuna,
                    sifra_radnika: sifra_radnika
                },
                success: function(response) {
                    document.getElementById('preostali_dani').value = response;
                    document.getElementById('vidljiv-preostali-dani').style.display = 'block';

                }
            });
        }


        function odabranoDana() {
            let date_range = document.getElementById('calendar-range').value;

            $.ajax({
                method: 'GET',
                url: '{{ route('odabrano-dana') }}',
                dataType: 'json',
                data: {
                    date_range: date_range
                },
                success: function(response) {
                    document.getElementById('odabrani_dani').value = response;

                    if (response === 0) {
                        document.getElementById('vidljiv-odabrani-dani').style.display = 'none';
                    } else {
                        document.getElementById('vidljiv-odabrani-dani').style.display = 'block';
                    }
                }
            })
        }



        function istorijaZaPeriod() {
            let obracun = document.getElementById('godina_obracuna_istorija').value;

            dataTableIstorija.search(obracun);

        }


        // function minDate() {
        //     const today = new Date();
        //     const tomorrow = new Date();

        //     return tomorrow.setDate(today.getDate() + 1);
        // }

        if (document.getElementById('calendar-range')) {

            flatpickr('#calendar-range', {
                "minDate": new Date().fp_incr(1),
                // "minDate": minDate(),
                "mode": "range",
                "dateFormat": "d.m.Y",
                "locale": "sr",
                "static": false
            });
        }

        // if (document.getElementById('choices-gender')) {
        //     var gender = document.getElementById('choices-gender');
        //     const example = new Choices(gender);
        // }

        // if (document.getElementById('choices-language')) {
        //     var language = document.getElementById('choices-language');
        //     const example = new Choices(language);
        // }

        // if (document.getElementById('tip_zaposlenja')) {
        //     var skills = document.getElementById('tip_zaposlenja');
        //     const example = new Choices(skills, {
        //         delimiter: ',',
        //         editItems: false,
        //         maxItemCount: 5,
        //         removeItemButton: false,
        //         addItems: false
        //     });
        // }



        // var openFile = function(event) {
        //     var input = event.target;
        //     console.console.log(input);
        //     // Instantiate FileReader
        //     var reader = new FileReader();
        //     reader.onload = function() {
        //         imageFile = reader.result;

        //         document.getElementById("imageChange").innerHTML = '<img width="200" src="' + imageFile +
        //             '" class="rounded-circle w-100 shadow" />';
        //     };
        //     reader.readAsDataURL(input.files[0]);
        // };
    </script>
@endpush
