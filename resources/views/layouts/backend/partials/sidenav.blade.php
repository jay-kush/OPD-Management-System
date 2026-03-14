<!--[ Left Sidebar Navigation ] start -->
<div class="vertical-menu pt-2">
    <div data-simplebar class="h-100">

        <!--[ Sidemenu ] start -->
        <div id="sidebar-menu">

            <!--[ Left Menu ] start -->
            <ul class="metismenu list-unstyled" id="side-menu">

                <!-- Dashboard -->
                <li>
                    <a href="{{ url(auth()->user()->role_id == 1 ? '/admin/index' : (auth()->user()->role_id == 2 ? '/doctor/index' : '/manager/index')) }}"
                        class="waves-effect">
                        <i class="bx bx-home-circle"></i>
                        <span key="t-chat">Dashboard</span>
                    </a>
                </li>

                <!-- Role-based links -->
                @if (auth()->user()->role_id == 1)
                    <!-- Admin-only links -->
                    <li>
                        <a href="/doctor" class="waves-effect">
                            <i class="bx bx-user"></i>
                            <span key="t-chat">All Doctors</span>
                        </a>
                    </li>
                    <li>
                        <a href="/manager" class="waves-effect">
                            <i class="bx bx-user"></i>
                            <span key="t-chat">All Managers</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/department" class="waves-effect">
                            <i class="bx bx-briefcase-alt"></i>
                            <span key="t-chat">Department</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/patient" class="waves-effect">
                            <i class="bx bx-smile"></i>
                            <span key="t-chat">Register Patients</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/appointment" class="waves-effect">
                            <i class="bx bx-smile"></i>
                            <span key="t-chat">Manage Appointments</span>
                        </a>
                    </li>
                @elseif (auth()->user()->role_id == 2)
                    <!-- User-only links -->
                    <li>
                        <a href="/doctor/appointment" class="waves-effect">
                            <i class="bx bx-briefcase-alt"></i>
                            <span key="t-chat">View Appointments</span>
                        </a>
                    </li>
                    <li>
                        <a href="/doctor/appointment-history" class="waves-effect">
                            <i class="bx bx-smile"></i>
                            <span key="t-chat">View Patients History</span>
                        </a>
                    </li>
                @elseif (auth()->user()->role_id == 3)
                    <!-- Manager-only links (example) -->
                    <li>
                        <a href="/manager/patient" class="waves-effect">
                            <i class="bx bx-bar-chart"></i>
                            <span key="t-chat">Register Patients</span>
                        </a>
                    </li>
                    <li>
                        <a href="/manager/appointment" class="waves-effect">
                            <i class="bx bx-group"></i>
                            <span key="t-chat">Manage Appointments</span>
                        </a>
                    </li>
                @endif

            </ul>
        </div>
    </div>
</div>
