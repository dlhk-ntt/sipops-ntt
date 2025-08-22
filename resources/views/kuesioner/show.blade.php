@php
    $skema_ps = array(
        'HD' => 'Hutan Desa',
        'HKm' => 'Hutan Kemasyarakatan',
        'HTR' => 'Hutan Tanaman Rakyat',
    );
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $page_title }} :: {{ Cache::get('app')->code }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous"/>
    <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">
</head>
<body class="p-2">
    <div class="container m-auto p-3 rounded" style="background-color: #FAC898; max-width: 700px">
        <div>
            <div class="d-inline">
                <img src="{{ asset('img') }}/{{ strlen(Cache::get('app')->logo) ? Cache::get('app')->logo : 'NO_IMAGE.png' }}" alt="Logo" class="brand-image" style="opacity: .8; height: 50px">
            </div>
            <div class="d-inline m-3" style="font-size: 24pt">
                <b>{{ Cache::get('app')->code }}</b>
            </div>
        </div>
        <hr>
        <div>
            <h5 class="d-flex justify-content-center">Kuesioner Skema Perhutanan Sosial</h5>
            <table class="table table-borderless">
                <tr><td style="width:150px">Provinsi</td><td>: {{ $desa->nmprov }}</td></tr>
                <tr><td>Kabupaten/Kota</td><td>: {{ $desa->nmkab }}</td></tr>
                <tr><td>Kecamatan</td><td>: {{ $desa->nmkec }}</td></tr>
                <tr><td>Kelurahan/Desa</td><td>: {{ $desa->nmdesa }}</td></tr>
                </tr>
            </table>
        </div>
        <hr>
        @foreach (explode(', ', $desa->skema_ps) as $s)
            <div class="mb-3 bg-light rounded p-3">
                <h6>{{ $skema_ps[$s] }}</h6>
                @foreach ($pertanyaan[$s] as $p)
                    <div class="mt-2">
                        @php $idx = $loop->iteration @endphp
                        <div class="div-question">{{ $idx }}. {{ $p->question }}</div>
                        <div class="div-answer mx-3">
                            @foreach (explode('|', $p->choice) as $c)
                                <div>
                                    <input type="radio" id="rdo_{{ $s }}_{{ $idx }}" name="rdo_{{ $s }}_{{ $idx }}" value="{{ $loop->iteration }}">
                                    {{ $c }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
        <div class='mt-5 text-end'><button type='button' id='btn_next' class='btn btn-primary' onClick='alert("Terkirim!")'>Kirim</button></div>
    </div>
</body>
</html>