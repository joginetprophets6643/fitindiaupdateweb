<div class="container-fluid contr-bx">
    <div class="header on-print">
        <div class="head-rw">
            <div class="row">
                <div class="col-3">
                    <a href="{{ url('/home') }}" class="fit-logo">
                        <img src="{{asset('imgs/fit-india_logo.png') }}" alt="Fit India">
                    </a>
                </div>
                <div class="col-6">
                    <span class="gov-logo">
                        <a class="getlink " data-link="https://yas.nic.in/" href="javascript:void(0);">
                            <img src="{{asset('imgs/gov_logo.png') }}" alt="Government of India">
                        </a>
                    </span>
                </div>
                <div class="col-3 text-right">
                    <a class="getlink sai-logo" data-link="https://sportsauthorityofindia.nic.in/" href="javascript:void(0);" class="sai-logo">
                        <img src="{{asset('imgs/sai_trans_logo_new.jpg') }}" alt="SAI">
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="menu-bar on-print">
        <div class="row">
            <div class="col-12">
                <nav class="navbar navbar-expand-lg navbar-dark">
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse navbar-toggleable-lg" id="collapsibleNavbar">
                        <ul class="navbar-nav">
                            <li class="nav-item {{ (request()->is('home')) ? 'active' : 'active' }}">
                                <a class="nav-link  home-menu {{ (request()->is('home')) ? 'active' : '' }}" href="{{ route('home') }}"><i class="fa fa-home home_nav" aria-hidden="true"></i><span class="menu-txt">{{ __('home_content.home')}} <!--Home--></span></span></a>
                            </li>


                            <li class="nav-item {{ (request()->is('fit-india-cycling-drive')) ? 'active' : 'active' }}">
                                <a class="nav-link  home-menu {{ (request()->is('fit-india-cycling-drive')) ? 'active' : '' }}" href="{{url('fit-india-cycling-drive')}}">{{ __('home_content.fit-india-cycling-drive')}}</span></a>
                            </li>

                            <li class="nav-item {{ (request()->is('fit-india-school') || request()->is('fit-india-youth-club-certification')) ? 'active' : '' }}">
                                <a class="nav-link  {{ (request()->is('fit-india-school') || request()->is('fit-india-youth-club-certification')) ? 'active' : '' }}" href="fit-india-school"><span class="menu-txt">{{ __('home_content.fit_india_school')}} </span><span class="m-arrow"><svg
                                            xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24">
                                            <path d="M0 7.33l2.829-2.83 9.175 9.339 9.167-9.339 2.829 2.83-11.996 12.17z" />
                                        </svg></span></a>
                                <ul class="sub-menu">
                                    <li class="nav-item {{ (request()->is('fit-india-school')) ? 'active' : 'active' }}">
                                        <a class="nav-link {{ (request()->is('fit-india-school')) ? 'active' : '' }}" href="{{ url('fit-india-school') }}">{{ __('home_content.register_school_certification')}}</a>
                                    </li>
                                </ul>
                            </li>

                            <li class="nav-item {{ (request()->is('namo-cycling-club') || request()->is('namo-fit-india-youth-club')) ? 'active' : '' }}">
                                <a class="nav-link  {{ (request()->is('namo-cycling-club') || request()->is('namo-fit-india-youth-club')) ? 'active' : '' }}"
                                    {{-- href="javascript:void(0);"><span class="menu-txt">Namo Fit India Club</span><span class="m-arrow"><svg --}}
                                    href="javascript:void(0);"><span class="menu-txt">{{ __('home_content.namo-fit-india-club')}}</span><span class="m-arrow"><svg
                                            xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24">
                                            <path d="M0 7.33l2.829-2.83 9.175 9.339 9.167-9.339 2.829 2.83-11.996 12.17z" />
                                        </svg></span></a>
                                <ul class="sub-menu">
                                    <li class="nav-item ">
                                        <a class="nav-link {{ (request()->is('namo-cycling-club')  ? 'active' : '' )}}" href="{{url('namo-cycling-club')}}">{{ __('home_content.namo-fitIndia-club')}} <!--Dialogue Session 1--></a>
                                    </li>
                                    <li class="nav-item {{ (request()->is('namo-fit-india-youth-club')  ? 'active' : '' )}}"><a class="nav-link {{ (request()->is('namo-fit-india-youth-club')  ? 'active' : '' )}}" href="{{ url('namo-fit-india-youth-club') }}">{{ __('home_content.namo-fit-india-cycling-club')}} <!--Dialogue Session 2--></a></li>
                                </ul>
                            </li>

                            <li class="nav-item {{ (request()->is('influencer') || request()->is('influencer')) ? 'active' : '' }}">
                                <a class="nav-link  {{ (request()->is('influencer') || request()->is('influencer')) ? 'active' : '' }}" href="javascript:void(0);" pth="influencer"><span class="menu-txt"> {{ __('home_content.Fit_India_Influencer')}}<!--Fit India Influencer--></span><span class="m-arrow"><svg
                                            xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24">
                                            <path d="M0 7.33l2.829-2.83 9.175 9.339 9.167-9.339 2.829 2.83-11.996 12.17z" />
                                        </svg></span>
                                </a>
                                <ul class="sub-menu sub-menu_width">

                                    <li class="nav-item {{ (request()->is('fit-india-icons')) ? 'active' : '' }}"><a class="nav-link {{ (request()->is('fit-india-icons')) ? 'active' : '' }}" href="{{ url('fit-india-icons') }}">{{ __('home_content.Fit_India_Icons')}} <!--Fit India Icons--></a></li>
                                    <li class="nav-item {{ (request()->is('fit-india-champions')) ? 'active' : '' }}"><a class="nav-link {{ (request()->is('fit-india-champions')) ? 'active' : '' }}" href="{{ url('fit-india-champions') }}">{{ __('home_content.fit_india_champions')}} <!--Fit India Champions--></a></li>
                                    <li class="nav-item {{ (request()->is('fit-india-ambassador')) ? 'active' : '' }}"><a class="nav-link {{ (request()->is('fit-india-ambassador')) ? 'active' : '' }}" href="{{ url('fit-india-ambassador') }}">{{ __('home_content.fit_india_ambassadors')}} <!--Fit India Ambassadors--></a></li>
                                </ul>
                            </li>
                            <li class="nav-item {{ (request()->is('schooldashboard')) ? 'active' : '' }}"><a class="nav-link {{ (request()->is('schooldashboard')) ? 'active' : '' }}" href="{{ url('schooldashboard') }}">{{ __('home_content.Fit_India_Dashboard')}}</a></li>
                            <li class="nav-item {{ (request()->is('fit-india-yoga-centres')) ? 'active' : '' }}"><a class="nav-link {{ (request()->is('contact-us')) ? 'active' : '' }}" href="{{ url('contact-us') }}">{{ __('home_content.Contact_Us')}}</a></li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </div>