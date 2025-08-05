<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Zahtev za godišnji - Obaveštenje</title>
        <style type="text/css">
            body {
                margin: 0;
                padding: 0;
                font-family: Arial, sans-serif;
                font-size: 16px;
                line-height: 1.5;
                color: #333333;
                background-color: #f2f2f2;
            }
            .container {
                max-width: 600px;
                margin: 0 auto;
                padding: 20px;
                background-color: #ffffff;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                border-radius: 10px;
            }
            h1 {
                margin-top: 0;
                font-size: 28px;
                font-weight: bold;
                color: #333333;
            }
            p {
                 margin: 0 0 20px;
            }
            .btn {
                display: inline-block;
                 padding: 10px 20px;
                 background-color: #4CAF50;
                 color: #ffffff;
                 text-decoration: none;
                  border-radius: 5px;
            }
            .btn:hover {
                background-color: #3e8e41;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Zahtev za godišnji odmor</h1>
            <p>Poštovani,</p>
            <p>Želim da podnesem zahtev za odsustvo od {{  $podaci['odDoDatum'] }}.
                Ukupno {{ $podaci['odabrani_dani'] }} {{$podaci['odabrani_dani'] == 1 ? 'dan od' : 'dana od'}} preostalih {{$podaci['preostali_dani']}} dana.</p>
            <p>Obavestite me da li je to moguće i da li su potrebne dodatne informacije od mene.</p>
            <p>Hvala vam na vremenu i razumevanju.</p>
            {{-- @if ($url) --}}
                <a href="{{$url}}" class="btn">Odgovori na zahtev</a> <!-- link prema zahtevu-->
            {{-- @endif --}}
        </div>
    </body>
</html>
