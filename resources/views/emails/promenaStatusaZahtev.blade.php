<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Odgovor na zahtev za godišnji odmor</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 14px;
      color: #444;
    }
    h1 {
      color: #337ab7;
      margin-top: 0;
    }
    p {
      margin-top: 0;
      margin-bottom: 10px;
    }
    table {
      border-collapse: collapse;
      margin-bottom: 10px;
    }
    th {
      text-align: left;
      background-color: #f2f2f2;
      padding: 5px;
    }
    td {
      padding: 5px;
      border: 1px solid #ccc;
    }
    /* .btn {
      display: inline-block;
      padding: 8px 12px;
      background-color: #337ab7;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      margin-right: 10px;
    }
    .btn:hover {
      background-color: #23527c;
    } */
    .approved {
      color: #5cb85c;
      font-weight: bold;
    }
    .rejected {
      color: #d9534f;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <h1>Odgovor na zahtev za godišnji odmor</h1>
  <p>Poštovan{{$zahtev->radnik->POL == 'Z' ? 'a,' : 'i, '}} {{ Str::headline($zahtev->radnik->RADNIK) }}</p>
  <p>Želimo da Vas obavestimo da je Vaš zahtev za godišnji odmor
    @if ($zahtev->odbijen())
        {{' odbijen.'}}
    @elseif($zahtev->odobren())
        {{' odobren.'}}
    @endif
  </p>
  <table>
    <tr>
      <th>Datum početka:</th>
      <td>{{$zahtev->OD_DATUMA->format('d.m.Y')}}</td>
    </tr>
    <tr>
      <th>Datum završetka:</th>
      <td>{{$zahtev->DO_DATUMA->format('d.m.Y')}}</td>
    </tr>
    <tr>
      <th>Broj dana:</th>
      <td>{{$podaci['odabrani_dani']}}</td>
    </tr>
    <tr>
      <th>Razlog:</th>
      <td>{{$zahtev->RAZLOG}}</td>
    </tr>
  </table>

    Godišnji odmor je
    @if ($zahtev->odbijen())
        <p class="rejected"> odbijen. Razlog: {{$podaci['odbijen_razlog']}}.</p>
    @elseif($zahtev->odobren())
        <p class="approved">{{' odobren.'}}</p>
    @endif
    <br>
  <p>Hvala Vam na razumevanju.</p>
</body>
</html>
