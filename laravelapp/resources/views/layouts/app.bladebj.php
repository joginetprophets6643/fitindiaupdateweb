<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta name="twitter:card" value="summary">

    <!-- CSRF Token  -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="msapplication-TileImage" content="{{ asset('images/fit-fav.ico') }}" />
    <title>@yield('title')</title>
    <meta name="google-site-verification" content="2g4kCQ7eO2Ntl8CxtdYM6mLLsQz4CkmI1qU4GmnaaZA" />
    <link rel="icon" href="{{ asset('images/fit-fav.ico') }}" sizes="32x32" />
    <link rel="icon" href="{{ asset('images/fit-fav.ico') }}" sizes="192x192" />
    <link rel="apple-touch-icon-precomposed" href="{{ asset('images/fit-fav.ico') }}" />

    <!-- <link rel="stylesheet" href="{{ asset('fonts/bootstrap.min.css') }}" media="screen"> -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" media="screen">
    <link rel="stylesheet" href="{{ asset('css/font-awesome.css') }}" media="screen">

    <link rel="stylesheet" href="{{ asset('css/dashboard.min.css') }}" media="screen">
    <!-- <link href="{{ asset('css/print.min.css') }}" rel="stylesheet" media="all">   -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet" media="all">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet" media="screen">
    <link href="{{ asset('css/print.css') }}" rel="stylesheet" media="print">
    <script src="{{ asset('js/jquery.min.js')}}"></script>
    <script src="{{ asset('js/popper.min.js')}}"></script>
    <script src="{{ asset('js/bootstrap.min.js')}}"></script>

    <!-- Raj -->
    <style>
        .close {
            position: absolute;
            right: -30px;
            top: 0;
            z-index: 999;
            font-size: 2rem;
            font-weight: normal;
            color: #fff;
            opacity: 1;
        }
    </style><!-- Raj close -->


</head>

<body>
    <?php
    if (!empty($_GET['m'])) { ?>
        <style>
            #top-header,
            .header,
            .menu-bar,
            #footer_ab,
            #top-header_web,
            .cust_navbar_mob {
                display: none;
            }
        </style>
    <?php } ?>
    <div class="container-fluid" id="@yield('pageid')">
        <div class="cust_navbar_mob">
            <p>Accessibility Options</p>
        </div>
        <!-- Top Header Bar -->
        <div id="top-header">
        </div>
        <div id="top-header_web" class="mob_flex">
            <!-- <div class="top-header_Flex"> -->

            <!-- Raj -->
            <div class="top_head_item on-print">
               
            </div><!-- Raj close -->

          

            @php
            $active_section = request()->segment(count(request()->segments()));
            $active_section_id = "id='$active_section'";
            @endphp
            <div class="forMob on-print">
                <ul>
                    @guest

                    <li class="nav-item l_area log">
                        @if (Route::has('login'))
                        <span><a class="nav-link" href="{{ route('login') }}">{{ __('home_content.Login')}} </a></span>
                        @endif
                    </li>
                    <li class="nav-item l_area reg">
                        @if (Route::has('register'))
                        <span><a class="nav-link" href="{{ route('register') }}">{{ __('home_content.Register')}}
                           
                        </a></span>
                        @endif
                    </li>

                    @else
                    <li class="nav-item dropdown">
                        <?php
                        $uname = Auth::user()->name;
                        $scname = htmlspecialchars_decode($uname);
                        ?>
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="{{ url('dashboard') }}" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            {{ $scname }}
                        </a>

                        <div class="dropdown-menu  top-bar-li cus_drop " aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="{{ url('dashboard') }}">
                                {{ __('home_content.My_account')}}
                            </a>
                            @if(Auth::user()->role == 'school')
                            <a class="dropdown-item" href="{{ url('school-profile') }}">
                                {{ __('home_content.Edit_Profile')}} 
                            </a>
                            <a class="dropdown-item" href="{{ url('edit-school-password') }}">
                                {{ __('home_content.change_password')}} 
                            </a>
                            @else
                            <a class="dropdown-item" href="{{ url('edit-profile') }}">
                                {{ __('home_content.Edit_Profile')}} 
                            </a>
                            @endif
                            <a class="dropdown-item last_child" href="{{ route('logout') }}" data-toggle="modal" data-target="#logoutDivId">
                       
                                {{ __('home_content.Logout')}}
                               
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                    @endguest

                </ul>
            </div>


            <div class="log_reg">
                <div class=" log_status">
                    <ul class="navbar-nav ml-auto cust_navbar on-print">
                        <li class="nav-item"> <a href="#{{$active_section}}">{{ __('home_content.Skip_to_Main_Content')}}</a></li>
                        <li class="nav-item resizable"> <a href="Javascript:void(0);" id="increaseFont">A+</a></li>
                        <li class="nav-item resizable"> <a href="Javascript:void(0);" id="resetFont">A</a></li>
                        <li class="nav-item resizable"> <a href="Javascript:void(0);" id="decreaseFont">A-</a></li>
                        <li class="nav-item contra resizable"><i class="fa fa-adjust construle" aria-hidden="true"></i>
                         
                        </li>
                        <li class="nav-item" id="printId"> <a href="Javascript:void(0);" onclick="printFile()">{{ __('home_content.Print')}}</a></li>
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="{{ url('dashboard') }}" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ __('home_content.Language')}} </a>
                            <div class="dropdown-menu  top-bar-li cus_drop cus_drop_EH " aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ url('lang/en')}}">{{ __('home_content.English')}}</a>
                                <a class="dropdown-item" href="{{ url('lang/hn')}}">{{ __('home_content.Hindi')}} </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
    <!-- Top Header Bar end-->


    <div class="modal fade" id="logoutDivId" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title logohead_value" id="exampleModalLabel"> Are you sure you want to logout?</h5>
                 
                </div>
                <div class="modal-body">
                    <p class="logclass">Before you go...</p>
                    <p class="logcontent">Stay up to date with fresh fitness content<br> <strong>&</strong> <br>event related informations.</p>
                    <h1 class="followus">Follow Us</h1>
                    <p class="logclass"> On our social networks</p>
                    <div class="logoutarea">
                        <ul class="s_link logoutSocial">
                            <li>
                                <a class="font_f f_c"
                                    href="{{ route('redirect', ['url' => 'https://www.facebook.com/FitIndiaOff/']) }}"
                                    target="_blank"
                                    rel="noopener noreferrer">
                                    <i class="fa fa-facebook" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li>
                                <a class="font_f t_c"
                                    href="{{ route('redirect', ['url' => 'https://twitter.com/FitIndiaOff']) }}"
                                    target="_blank"
                                    rel="noopener noreferrer">
                                    <i class="fa fa-twitter" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li>
                                <a class="font_f y_c"
                                    href="{{ route('redirect', ['url' => 'https://www.youtube.com111/channel/UCQtxCmXhApXDBfV59_JNagA']) }}"
                                    target="_blank"
                                    rel="noopener noreferrer">
                                    <i class="fa fa-youtube-play" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li>
                                <a class="font_f i_c"
                                    href="{{ route('redirect', ['url' => 'https://www.instagram.com/fitindiaoff/']) }}"
                                    target="_blank"
                                    rel="noopener noreferrer">
                                    <i class="fa fa-instagram" aria-hidden="true"></i>
                                </a>
                            </li>
                        </ul>

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                    <button type="button" class="btn btn-primary logoutid">Yes</button>
                </div>
            </div>
        </div>
    </div>
    <script>
    const routes1 = {
        logout_session: "{{ route('logout-session') }}"
    };
    const csrfToken1 = "{{ csrf_token() }}";
</script>

    <script>
      $(document).ready(function () {
    $('.logoutid').click(function (e) {
        e.preventDefault();
        // 🔹 URL call via GET (Laravel route)
        window.location.href = routes1.logout_session;
    });
});


        function logoutfn() {

        }
    </script>
    <script>
        $('a[href*="#"]').on('click', function(e) {
            e.preventDefault();

            $('html, body').animate({
                scrollTop: $($(this).attr('href')).offset().top
            }, 500, 'linear');
        });


        $(document).ready(function() {

            $(".cust_navbar_mob").click(function() {
                $("#top-header").slideToggle("fast", "swing")
            })
        })


        function printFile() {
            window.print();
            return false;
        }

        $(document).ready(function() {
            var state = false;
            addCssfun = function() {
                    addCSS('./css/contract.css')
                },
                removefun = function() {
                    $('#cont_id').remove();
                };

            $(".contra").click(function() {
                state = !state;
                if (!state) {
                    removefun();
                    $('.construle').css('color', '#fff')
                } else {
                    addCssfun();
                    $('.construle').css('color', '#ff8b0c');
                }

            });

            $("#increaseFont").click(function() {
                var originalFontSize = $(resize).css('font-size');
                //alert("originalFontSize  "+originalFontSize)
                var originalFontNumber = parseFloat(originalFontSize, 10);
                var newFontSize = originalFontNumber + 1;
                $(resize).css('font-size', newFontSize);
                return false;
            });



            var resize = new Array('p,a', '.resizable');
            resize = resize.join(',');

            //resets the font size when "reset" is clicked
            var resetFont = $(resize).css('font-size');

            $("#resetFont").click(function() {
                $(resize).css('font-size', resetFont);
                $('.log_reg a').css('font-size', '12px');
                $('.top_head_item a').css('font-size', '12px');
                $('.panel-title a').css('font-size', '18px');
                $('p').css('font-size', '14px');
                $('body').css('font-size', '14px');


                return false;


            });


            $("#decreaseFont").click(function() {
                var originalFontSize = $(resize).css('font-size');
                var originalFontNumber = parseFloat(originalFontSize, 10);
                var newFontSize = originalFontNumber - 1;
                $(resize).css('font-size', newFontSize);
                return false;
            });


        })
        // Include CSS file
        function addCSS(filename) {
            var head = document.getElementsByTagName('head')[0];
            var style = document.createElement('link');
            style.href = filename;
            style.type = 'text/css';
            style.id = 'cont_id'
            style.rel = 'stylesheet';
            head.append(style);

        }
    </script>


    <!-- Header -->
    @include('layouts.header')
    <!-- Header end -->

    <!-- Content section -->
    @yield('content')


    <!-- Content section end-->

    <!-- Footer -->
    @include('layouts.footer1')
    <!-- Footer end-->

    </div>

    <div class="modal fade" id="videoId" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-xl modal-sm" role="document">
            <div class="modal-content">


                <div class="modal-body">

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <!-- 16:9 aspect ratio -->
                    <div class="embed-responsive embed-responsive-16by9">
                        <iframe class="embed-responsive-item" src="" id="video" allowscriptaccess="always" allow="autoplay"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- Raj close-->

    <script>
        $(document).ready(function() {
            var assessId = $('#top-header_web').find('.log_reg').html();
            $('#top-header').append(assessId);
        })
    </script>

    <script>
        $(document).ready(function() {
            $('a').click(function() {
                var linkdata = "";
                linkdata = $(this).attr('data-link');
                var html = "";

                if ($(this).hasClass("getlink")) {
                    html = '<div id="dynamicModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="confirm-modal" aria-hidden="true">';
                    html += '<div class="modal-dialog">';

                    html += '<div class="modal-content">';
                    html += '<div class="modal-header">';

                    html += '<h4>External site alert</h4>'
                    html += '</div>';
                    html += '<div class="modal-body">';
                    html += 'This link shall take you to a webpage outside';
                    html += ' ';
                    html += '<strong id="textlink">' + linkdata + '</strong>';;
                    html += '. For any query regarding the contents of the linked page, please contact the webmaster of the concerned website.';
                    html += '</div>';
                    html += '<div class="modal-footer linkchange">';
                    html += '<a class="btn  btn_custno" data-dismiss="modal">No</span></a>';
                    html += '<a class="btn btn-primary btn_custyes"  href="' + linkdata + '"  target="_blank"  >Yes</a>';
                    html += '</div>'; // content
                    html += '</div>'; // dialog
                    html += '</div>'; // footer
                    html += '</div>'; // modalWindow

                    $("#textlink").text(linkdata);
                    $(".linkchange a").prop('href', linkdata);
                    $('body').append(html);
                    $("#dynamicModal").modal();
                    $("#dynamicModal").modal('show');
                    $(".btn_custyes").bind("click", function() {
                        $("#dynamicModal").modal('hide');
                    });
                }
            });
            $(".btn_custno").click(function() {
                $('body').remove(html);
            })
        })
    </script>

    <!-- Raj -->
    <script>
        $(document).ready(function() {

            // Gets the video src from the data-src on each button

            var $videoSrc;
            $('.video-btn').click(function() {
                $videoSrc = $(this).data("src");
            });




            // when the modal is opened autoplay it
            $('#videoId').on('shown.bs.modal', function(e) {

                // set the video src to autoplay and not to show related video. Youtube related video is like a box of chocolates... you never know what you're gonna get
                $("#video").attr('src', $videoSrc + "?autoplay=1&amp;modestbranding=1&amp;showinfo=0");
            })



            // stop playing the youtube video when I close the modal
            $('#videoId').on('hide.bs.modal', function(e) {
                // a poor man's stop video
                $("#video").attr('src', "");
            })

        });
    </script>

</body>

</html>
