@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-main navbar-expand-lg  px-0 mx-4 shadow-none border-radius-xl z-index-sticky " id="navbarBlur"
        data-scroll="false">
        <div class="container-fluid py-1 px-3">
            @include('layouts.navbars.auth.topnav', ['title' => 'Dodela odgovornog lica'])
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
                    <h6 class="mb-0">Izmena odgovornog lica</h6>
                    <hr class="horizontal dark my-3">
                    {{-- <form role="form text-left" action="{{isset($radnik->odgovornoLice) ? route('odgovorno-lice.edit') : route('odgovorno-lice.store')}}" id="forma-zahtev" --}}
                    <form role="form text-left" action=" {{route('odgovorno-lice.update', $radnik->SIFRA_RADNIKA)}}" id="forma-zahtev"
                        method="POST">
                        @method('PATCH')
                        @csrf
                        <input type="hidden" name="sifra_radnika" id="sifra_radnika" value="{{ $radnik->SIFRA_RADNIKA }}">
                        <div class="col-12" id="radnik">
                            <label class="form-label mt-4">Radnik</label>
                            <input class="form-control" type="text" name="radnik"
                                id="radnik" value="{{ $radnik->RADNIK }}" readonly>
                        </div>
                        <div class="col-12">
                            <label class="form-label mt-4">Odgovorno lice <strong
                                    style="color: #dc3545!important">*</strong></label>
                            <select class="form-control" name="sifra_odgovornog_lica"
                                id="odgovorno_lice">
                                <option value="" selected hidden></option>
                                @foreach ($svi_radnici as $radnici)
                                    <option value="{{ $radnici->SIFRA_RADNIKA }}"
                                        {{ old('sifra_odgovornog_lica', $radnici->SIFRA_RADNIKA) == $radnik->odgovornoLice->SIFRA_ODGOVORNOG_LICA  ? 'selected' : '' }}
                                        >
                                        {{ $radnici->RADNIK }}</option>
                                @endforeach
                            </select>
                            @error('odgovorno_lice')
                                <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('radnik-management') }}" class="btn btn-light m-0">Nazad</a>
                            <button type="submit" class="btn bg-gradient-primary m-0 ms-2" id="btnSubmitZahtev">
                                Izmeni
                            </button>
                        </form>
                            {{-- @can('delete', $zahtev) --}}
                                <form action="{{ route('odgovorno-lice.obrisi', $radnik->OdgovornoLice->ID) }}" method="post" id="form-obrisi-odglice">
                                    @method('DELETE')
                                    @csrf
                                    <button
                                        onclick="return potvrdiBrisanje()"
                                        class="btn bg-gradient-danger m-0 ms-2">
                                        Obriši
                                    </button>
                                </form>
                            {{-- @endcan --}}
                        </div>
                </div>
            </div>
        </div>
        @include('layouts.footers.auth.footer')
    </div>

@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const choicesGodina = new Choices('#odgovorno_lice', {
                searchPlaceholderValue: "Pretraži odgovorno lice",
                itemSelectText: 'Klinkni da odabereš',
                searchFields: ['label', 'value'],
                shouldSort: false
            });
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

        // if (document.getElementById('calendar-range')) {
        //     flatpickr('#calendar-range', {
        //         "minDate": new Date().fp_incr(1),
        //         // "minDate": minDate(),
        //         "mode": "range",
        //         "dateFormat": "d.m.Y",
        //         "locale": "sr",
        //         "static": false
        //     });
        // }

        // function raspolozivoDana() {
        //     let godina_obracuna = document.getElementById('godina_obracuna').value;
        //     let sifra_radnika = document.getElementById('sifra_radnika').value;

        //     $.ajax({
        //         method: 'GET',
        //         url: '{{ route('raspolozivo-dana') }}',
        //         dataType: 'json',
        //         data: {
        //             godina_obracuna: godina_obracuna,
        //             sifra_radnika: sifra_radnika
        //         },
        //         success: function(response) {
        //             document.getElementById('preostali_dani').value = response;
        //             document.getElementById('vidljiv-preostali-dani').style.display = 'block';

        //         }
        //     });
        // }


        // function odabranoDana() {
        //     let date_range = document.getElementById('calendar-range').value;

        //     $.ajax({
        //         method: 'GET',
        //         url: '{{ route('odabrano-dana') }}',
        //         dataType: 'json',
        //         data: {
        //             date_range: date_range
        //         },
        //         success: function(response) {
        //             document.getElementById('odabrani_dani').value = response;
        //             console.log(response);
        //             if (response === 0) {
        //                 document.getElementById('vidljiv-odabrani-dani').style.display = 'none';
        //             } else {
        //                 document.getElementById('vidljiv-odabrani-dani').style.display = 'block';
        //             }
        //         }
        //     })
        // }

        var $forma = $("#forma-zahtev");
        $forma.submit(function(){
            $(this).find('#btnSubmitZahtev').html('<i class="fa fa-spinner fa-spin"></i> Pošalji');
            $('#btnSubmitZahtev').attr('disabled', 'true');
            $forma.submit(function(){
                return false;
            });
        });

        function potvrdiBrisanje()
        {
            if(confirm('Da li ste sigurni da želite da obrišete odgovorno lice?') === true){
                document.getElementById('#form-obrisi-odglice').submit();
            }else{
                return false;
            }
        }

    </script>
@endpush
