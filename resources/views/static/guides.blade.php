@extends('partials.template')

@section('menu_content')
<p>Berikut ini merupakan panduan penggunaan aplikasi.</p>
<table class="table table-borderless">
    <tr>
        <td>
            <a class="btn btn-primary" id="a-guide_mp4" href="/guides/mp4" target="_blank" title="{{ __('Klik untuk menampilkan') }}"><i class="fas fa-play"></i>&nbsp;&nbsp;&nbsp;&nbsp;{{ $data->guide_mp4 }}</a>
        </td>
    </tr>
    <tr>
        <td>
            <a class="btn btn-primary" id="a-guide_pdf" href="/guides/pdf" target="_blank" title="{{ __('Klik untuk menampilkan') }}"><i class="fas fa-file-pdf"></i>&nbsp;&nbsp;&nbsp;&nbsp;{{ $data->guide_pdf }}</a>
        </td>
    </tr>
</table>
@stop