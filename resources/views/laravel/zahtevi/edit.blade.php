@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl ">
        <div class="container-fluid py-1 px-3">
            @include('layouts.navbars.auth.topnav', ['title' => 'Izmeni zahtev'])
            <div class="sidenav-toggler sidenav-toggler-inner d-xl-block d-none ">
                <a href="javascript:;" class="nav-link p-0">
                    <div class="sidenav-toggler-inner">
                        <i class="sidenav-toggler-line bg-white"></i>
                        <i class="sidenav-toggler-line bg-white"></i>
                        <i class="sidenav-toggler-line bg-white"></i>
                    </div>
                </a>
            </div>
            <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4 " id="navbar">
                <div class="ms-md-auto pe-md-3 d-flex align-items-center"></div>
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
                    <li class="nav-item position-relative pe-2 d-flex align-items-center">
                        <a href="javascript:;" class="nav-link text-white p-0" id="dropdownMenuButton"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-bell cursor-pointer"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container-fluid my-5 py-2">
        <div class="d-flex justify-content-center mb-5">
            <div class="col-lg-9 mt-lg-0 mt-4">
                <!-- Card zahtev -->
                <div class="card mt-4" id="basic-info">
                    <div class="card-header">
                        <h5>Izmeni zahtev za {{ svakaRecPocetnoVelikoSlovo($zahtev->radnik->RADNIK) }}</h5>
                        @if ($zahtev->naCekanju())
                            <span class="badge bg-gradient-info">Na čekanju</span>
                        @elseif($zahtev->odobren())
                            <span class="badge bg-gradient-success">Odobren</span>
                        @elseif($zahtev->odbijen())
                            <span class="badge bg-gradient-danger">Odbijen</span>
                        @endif
                    </div>
                    <div class="card-body pt-0">
                        <form method="POST" action="{{ route('radnik-zahtev-update', $zahtev->ID) }}" id="forma-zahtev">
                            @method('PATCH')
                            @csrf
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label mt-4">Datum Od - Do <strong
                                            style="color: #dc3545!important">*</strong></label><br>
                                    <input class="form-control" type="text" name="odDoDatum"
                                        id="calendar-range" value="{{ old('odDoDatum',$zahtev->odDoDatum )}}"
                                        onchange="odabranoDana()">
                                    @error('odDoDatum')
                                        <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                                    @enderror
                                    <span class="bar"></span>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Preostali dani</label>
                                    <div class="input-group">
                                        <input id="preostali_dani" name="preostali_dani"
                                            value="{{ old('preostali_dani', $raspolozivoDana) }}"
                                            class="form-control" type="text" readonly>
                                    </div>
                                    @error('preostali_dani')
                                        <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                                    @enderror
                                </div>
                                <div class="col-6" id="vidljiv-odabrani-dani">
                                    <label class="form-label">Odabrano dana</label>
                                    <div class="input-group">
                                        <input id="odabrani_dani" name="odabrani_dani"
                                            value="{{ old('odabrani_dani', $odabranoDana)}}"
                                            class="form-control" type="text" readonly>
                                    </div>
                                    @error('odabrani_dani')
                                        <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mt-2">
                                <label class="form-label">Razlog</label>
                                <div class="input-group">
                                    <textarea class="form-control" id="razlog" name="razlog" rows="3" placeholder="Razlog odsustva">{{ old('razlog', prvaRecVelikoSlovo($zahtev->RAZLOG)) }}</textarea>
                                </div>
                                @error('password')
                                    <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                                @enderror
                            </div>
                            <div class="d-flex justify-content-end mt-4">
                                <a href="{{ route('radnik-zahtev') }}" class="btn btn-light m-0">Nazad</a>
                                @can('update', $zahtev)
                                    @if (!$zahtev->naCekanju())
                                        <button type="submit" class="btn bg-gradient-info m-0 ms-2" name="status" id="btnCekanje" value="0">Na čekanju</button>
                                    @endif
                                    @if (!$zahtev->odobren())
                                        <button type="submit" class="btn bg-gradient-success m-0 ms-2" name="status" id="btnOdobren" value="1">Odobri</button>
                                    @endif
                                    @if (!$zahtev->odbijen())
                                        <button type="button" class="btn bg-gradient-danger m-0 ms-2" data-bs-toggle="modal" data-bs-target="#modal-odbijen" id="btnOdbaciModal">Odbaci</button>
                                            <!-- Modal Zahtev za godisnji -->
                                            <div class="modal fade" id="modal-odbijen" data-bs-backdrop="static" data-bs-keyboard="false"
                                            tabindex="-1" role="dialog" aria-labelledby="modal-zahtev" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <div class="col-12">
                                                            <label class="form-label mt-4">Razlog odbijanja</label>
                                                            <textarea class="form-control" id="odbijen_razlog" name="odbijen_razlog" rows="3" placeholder="Opciono navedite razlog odbijanja"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn bg-gradient-secondary"
                                                            data-bs-dismiss="modal">Odustani</button>
                                                        <button type="submit"
                                                            class="btn bg-gradient-danger" name="status" value="2" id="btnOdbaci">Odbaci</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endcan
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footers.auth.footer')
@endsection
@push('js')
    <script>
        if (document.getElementById('calendar-range')) {
            flatpickr('#calendar-range', {
                // "minDate": new Date().fp_incr(1),
                // "minDate": minDate(),
                "mode": "range",
                "dateFormat": "d.m.Y",
                "locale": "sr",
                "static": false
            });
        }

        function odabranoDana() {
            let datum = document.getElementById('calendar-range').value;
            // let do_datuma = document.getElementById('do_datuma').value;

            $.ajax({
                method: 'GET',
                url: '{{ route('odabrano-dana') }}',
                dataType: 'json',
                data: {
                    date_range: datum
                },
                success: function(response) {
                    document.getElementById('odabrani_dani').value = response;
                }
            })
        }

        var $forma = $("#forma-zahtev");
        $forma.submit(function(){
            $forma.submit(function(){
                return false;
            });
        });
    </script>
@endpush
