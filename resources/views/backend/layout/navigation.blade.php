<div class="nav-header">
    <a href="{{ route('home') }}" class="brand-logo">
        <img id="brand-logo" src="{!! url('assets/images/mp-full-color.png') !!}" width="160" alt=""
            style="display:block;">
        <img id="brand-logo2" src="{!! url('assets/images/25.png') !!}" width="50" alt="" style="display:none;">
    </a>
    <div class="nav-control">
        <div class="hamburger">
            <span class="line"></span><span class="line"></span><span class="line"></span>
        </div>
    </div>
</div>
<!--**********************************
    Nav header end
***********************************-->


<!--**********************************
    Header start
***********************************-->
@php
use App\Models\HRIS\MasterEmployee;
@endphp
<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
                <div class="header-left">
                    <div class="dashboard_bar">
                        {{ $data['title'] }}
                    </div>
                </div>
                <ul class="navbar-nav header-right">
                    <li class="nav-item dropdown header-profile">
                        <a class="nav-link" style="background-color: root('--rgba-primary-6');"
                            href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
                            <img src="https://hris.medikaplaza.com/upload/doc_profile/{{ MasterEmployee::where('nik_karyawan', Auth::user()->nik)->first()->photo ?? url('assets/images/profile/12.png') }}"
                                width="20" alt="">
                            <div class="header-info">
                                <span class="text-black">{{ Auth::user()->name }}<i class="fa fa-caret-down ms-3"
                                        aria-hidden="true"></i></span>
                                <span class="text-black" style="font-size: 10px;">{{ Auth::user()->email }}</span>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="{{ route('profile.view') }}" class="dropdown-item ai-icon">
                                <svg id="icon-user1" xmlns="http://www.w3.org/2000/svg" class="text-primary" width="18"
                                    height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span class="ms-2">Profile </span>
                            </a>
                            <a href="{{ route('logout') }}" class="dropdown-item ai-icon">
                                <svg id="icon-logout" xmlns="http://www.w3.org/2000/svg" class="text-danger" width="18"
                                    height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                <span class="ms-2">Logout </span>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>