<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    {{-- <title>Admin | OPD Management</title> --}}
    <meta name="robots" content="noindex, follow" />
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    @yield('meta')
    @include('layouts.backend.partials.style')


    @yield('style')
</head>

<body data-sidebar="dark" data-layout-mode="light">
    <!-- Loader Overlay -->
    {{-- <div id="formLoader"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.8); z-index:9999; justify-content:center; align-items:center;">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div> --}}
    {{-- <div id="formLoader"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.8); z-index:9999; justify-content:center; align-items:center;">
        <img src="{{asset('assets/loader.gif')}}" alt="Loading..." style="width: 80px; height: 80px;" />
    </div> --}}

    <!-- [ Start: Layout Wrapper ] -->
    <div id="layout-wrapper">
        @include('layouts.backend.partials.header')


        <div style="position:absolute; top:75px; right: 10px; z-index: 9999;">
            @if (session()->has('success'))
                <div class="alert alert-success fade show" role="alert">
                    <span class="alert-inner--text"><strong>Success !</strong> {{ session()->get('success') }}</span>
                </div>
            @endif
            @if (session()->has('error'))
                <div class="alert alert-danger fade show" role="alert">
                    <span class="alert-inner--text"><strong>Success !</strong> {{ session()->get('error') }}</span>
                </div>
            @endif
        </div>

        <div class="modal fade" id="messageModal" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header bg-success">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <p class="text-success" style="margin-bottom: 0;padding-right: 35px;" id="messageData"><b>Some
                                text in the modal.</b></p>
                    </div>
                </div>

            </div>
        </div>
        <!--[ Main Header ] start -->

        @include('layouts.backend.partials.sidenav')

        <!--[ Main Content ] start -->
        <div class="main-content">
            @yield('content')
            @include('layouts.backend.partials.footer')
        </div>

    </div>

    <script type="text/javascript">
        function slug_url(get, id) {
            var data = $.trim(get);
            var string = data.replace(/[^A-Z0-9]/ig, '-')
                .replace(/\s+/g, '-') // collapse whitespace and replace by -
                .replace(/-+/g, '-'); // collapse dashes;
            var finalvalue = string.toLowerCase();
            document.getElementById(id).value = finalvalue;
        }

        setTimeout(function() {
            $(".alert").fadeOut();
        }, 3000);
    </script>
    <script>
        $(document).ready(function() {
            // Initialize Dropify
            $('.dropify').dropify();
        });
    </script>

    @php
        $statusMessage = '';
        if (session()->get('success')) {
            $statusMessage = session()->get('success');
        } elseif (session()->get('error')) {
            $statusMessage = session()->get('error');
        } elseif (session()->get('failure')) {
            $statusMessage = session()->get('failure');
        }
    @endphp


    @include('layouts.backend.partials.script')

    @yield('script')

    {{-- <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 🔄 Show loader on form submit
            const form = document.querySelector("form");
            form.addEventListener("submit", function() {
                document.getElementById("formLoader").style.display = "flex";
            });
        });
    </script> --}}


</body>

</html>
