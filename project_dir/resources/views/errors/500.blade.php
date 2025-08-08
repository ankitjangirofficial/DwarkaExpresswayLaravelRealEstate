<!doctype html>
<html lang="en-US">
<!-- This Website developed by ANK GROUPS (Narendra jangir) -->

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="theme-color" content="#032a63">
    @include('web.layouts.head')
</head>

<body>
    <div class="container-scroller">
        <div class="main-panel">
            @include('web.layouts.header')
            <div class="content-wrapper">
                <div class="container card text-center">
                    <font style="font-size:100px;" class="text-muted">Error! 500</font>
                    <p class="text-muted">Something went wrong! Please check url OR try again.</p>
                    <a href="{{URL::to('/')}}"><button class="btn btn-primary">Go To Home</button></a>
                </div>
            </div>
            @include('web.layouts.footer')
        </div>
    </div>
    @include('web.layouts.script')
</body>

</html>