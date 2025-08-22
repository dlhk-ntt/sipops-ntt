{{-- @dd($data) --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document Viewer: {{ $data->name }}</title>
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">
</head>
<body class="p-0 m-0">
    <iframe src="/file/regulation/{{ $data->file }}" allowfullscreen webkitallowfullscreen class="w-100" frameBorder="0"></iframe>
    {{-- <iframe src="/ViewerJS/index.html#../file/regulation/{{ $data->file }}" allowfullscreen webkitallowfullscreen class="w-100"></iframe> --}}
</body>
<!-- jQuery -->
<script src="{{ asset('adminlte') }}/plugins/jquery/jquery.min.js"></script>
<script>
    $(window).resize(function() {
        resizeIframe();
    });
    function resizeIframe() {
        height = $(window).height();
        $('iframe').css('height', height);
    }
    resizeIframe();
</script>
</html>