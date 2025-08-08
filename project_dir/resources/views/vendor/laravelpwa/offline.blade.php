<!doctype html>
<html lang="en">
<!-- This Website developed by ANK GROUPS (Narendra jangir) -->

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="theme-color" content="#e74c3c">
    @include('web.layouts.head')
</head>

<body>
    <div class="wrapper">
        @include('web.layouts.preloader')
            @include('web.layouts.header')
            <h1>You are currently not connected to any networks.</h1>
            @include('web.layouts.footer')
    </div>
    @include('web.layouts.script')
</body>

</html>
