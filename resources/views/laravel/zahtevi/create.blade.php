@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-main navbar-expand-lg  px-0 mx-4 shadow-none border-radius-xl z-index-sticky " id="navbarBlur"
        data-scroll="false">
        <div class="container-fluid py-1 px-3">
            @include('layouts.navbars.auth.topnav', ['title' => 'Zahtev za godišnji odmor'])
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
        </div>
    </nav>
    <!-- End Navbar -->
    <div class="container-fluid py-4">
        <div class="row mb-5">
            <div class="col-lg-9 col-12 mx-auto">
                <div class="card card-body mt-4">
                    <h6 class="mb-0">Nov zahtev za godišnji odmor</h6>
                    <hr class="horizontal dark my-3">
                    <form role="form text-left" action="{{ route('radnik-zahtev.store') }}" id="forma-zahtev"
                        method="POST">
                        @csrf
                        <input type="hidden" name="sifra_radnika" id="sifra_radnika" value="{{ $sifra_radnika }}">
                        <input type="hidden" name="broj_obracuna" value="5">
                        <div class="col-12">
                            <label class="form-label mt-4">Vrsta odsustva <strong
                                    style="color: #dc3545!important">*</strong></label>
                            <select class="form-control" name="godina_obracuna"
                                id="godina_obracuna" onchange="raspolozivoDana()">
                                <option value="" selected hidden></option>
                                @foreach ($godineObracuna as $godina)
                                    <option value="{{ $godina }}"
                                        {{ old('godina_obracuna') == $godina ? 'selected' : '' }}>
                                        {{ $godina }}</option>
                                @endforeach
                            </select>
                            @error('godina_obracuna')
                                <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                            @enderror
                        </div>
                        <div class="col-12" id="vidljiv-preostali-dani">
                            <label class="form-label mt-4">Broj preostalih dana</label>
                            <input class="form-control" type="text" name="preostali_dani"
                                id="preostali_dani" value="{{ old('preostali_dani') }}" readonly>
                            @error('preostali_dani')
                                <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label mt-4">Datum Od - Do <strong
                                    style="color: #dc3545!important">*</strong></label><br>
                            <input class="form-control" type="text" name="odDoDatum"
                                id="calendar-range" value="{{ old('odDoDatum') }}"
                                onchange="odabranoDana()">
                            @error('odDoDatum')
                                <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                            @enderror
                            <span class="bar"></span>
                        </div>
                        <div class="col-12" id="vidljiv-odabrani-dani">
                            <label class="form-label mt-4">Broj odabranih dana</label>
                            <input class="form-control" type="text" name="odabrani_dani"
                                id="odabrani_dani" value="{{ old('odabrani_dani') }}" readonly>
                            @error('odabrani_dani')
                                <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label mt-4">Razlog</label>
                            <textarea class="form-control" id="razlog" name="razlog" rows="3" placeholder="Razlog odsustva">{{ old('razlog') }}</textarea>
                            @error('razlog')
                                <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('profil-info', $sifra_radnika) }}" class="btn btn-light m-0">Nazad</a>
                            <button type="submit" class="btn bg-gradient-primary m-0 ms-2" id="btnSubmitZahtev">Pošalji</button>
                        </div>
                        {{-- <div class="text-center">
                            <button type="submit"
                                class="btn btn-round bg-gradient-primary btn-lg w-100 mt-4 mb-0">Pošalji
                                zahtev</button>
                            <button type="button"
                                class="btn btn-round bg-gradient-secondary btn-lg w-100 mt-4 mb-0"
                                data-bs-dismiss="modal" onclick="resetZahtev()">Odustani</button>
                        </div> --}}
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
            const choicesGodina = new Choices('#godina_obracuna', {
                searchPlaceholderValue: "Pretraži godinu",
                itemSelectText: 'Klinkni da odabereš',
                searchFields: ['label', 'value'],
                shouldSort: false
            });
        });


        if (document.getElementById('godina_obracuna').value == '') {
            document.getElementById('vidljiv-preostali-dani').style.display = 'none';
        } else {
            document.getElementById('vidljiv-preostali-dani').style.display = 'block';
        }

        if (document.getElementById('calendar-range').value == '') {
            document.getElementById('vidljiv-odabrani-dani').style.display = 'none';
        } else {
            document.getElementById('vidljiv-odabrani-dani').style.display = 'block';
        }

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
                    console.log(response);
                    if (response === 0) {
                        document.getElementById('vidljiv-odabrani-dani').style.display = 'none';
                    } else {
                        document.getElementById('vidljiv-odabrani-dani').style.display = 'block';
                    }
                }
            })
        }

        var $forma = $("#forma-zahtev");
        $forma.submit(function(){
            $(this).find('#btnSubmitZahtev').html('<i class="fa fa-spinner fa-spin"></i> Pošalji');
            $('#btnSubmitZahtev').attr('disabled', 'true');
            $forma.submit(function(){
                return false;
            });
        });

    </script>
@endpush
