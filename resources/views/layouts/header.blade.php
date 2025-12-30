<!-- Navbar + Sidebar (reworked) -->
<style>
/* ----------------------------------------------------
   LIGHT THEME COLORS
---------------------------------------------------- */
:root {
    --navbar-bg: #e9eaec;    /* light grey navbar */
    --sidebar-bg: #dfe0e2;   /* light grey sidebar */
    --text-dark: #2a2c30;
    --text-muted: #6e7075;
    --panel-bg: #ffffff;     /* mega menu white */
    --panel-border: #d7d8db;
}

/* ----------------------------------------------------
   NAVBAR BASE
---------------------------------------------------- */
.main-header.navbar {
    background: var(--navbar-bg);
    border-bottom: 1px solid var(--panel-border);
    height: 62px;
    display: flex;
    align-items: center;
}

/* Navbar links (categories) */
.main-header .nav-link {
    color: var(--text-dark) !important;
    font-size: 14px;
    font-weight: 600;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.main-header .nav-link:hover {
    background: rgba(0,0,0,0.05);
    border-radius: 6px;
}

/* Navbar icons */
.main-header .nav-link i {
    font-size: 16px;
    color: var(--text-muted);
}

/* ----------------------------------------------------
   NAVBAR LEFT ALIGN MENU (IMPORTANT FIX)
---------------------------------------------------- */
.navbar-center {
    display: flex;
    flex: 1;
    justify-content: flex-start; /* <<< LEFT ALIGNED */
    gap: 10px;
}

.center-dropdown {
    position: relative;
}

.center-dropdown .dropdown-panel {
    display: none;
    position: absolute;
    top: 50px;
    background: var(--panel-bg);
    padding: 12px 16px;
    min-width: 220px;
    border-radius: 10px;
    border: 1px solid var(--panel-border);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    z-index: 3000;
}

.center-dropdown.open .dropdown-panel {
    display: block;
}

.center-dropdown .dropdown-panel a {
    display: block;
    padding: 8px 0;
    color: var(--text-dark);
}

.center-dropdown .dropdown-panel a:hover {
    background: #f0f1f3;
    border-radius: 5px;
    padding-left: 10px;
}

/* ----------------------------------------------------
   MEGA-MENU (LEFT ALIGNED)
---------------------------------------------------- */
.mega-panel {
    position: absolute;
    top: 60px;                    /* <<< LEFT aligned */
    background: var(--panel-bg);
    padding: 22px 24px;
    min-width: 540px;
    border-radius: 10px;
    border: 1px solid var(--panel-border);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    display: none;
    z-index: 3000;

}

.nav-item {
    position: relative; /* anchor dropdown to whole item */
}

.nav-item.open > .mega-panel {
    display: block;
}

/* Mega menu columns */
.mega-panel .col {
    display: inline-block;
    width: 45%;
    vertical-align: top;
    margin-right: 4%;
}
.mega-panel .col:last-child {
    margin-right: 0;
}

.mega-panel h4 {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 12px;
}

.mega-panel a {
    display: block;
    padding: 7px 0;
    color: var(--text-dark);
    font-size: 14px;
}

.mega-panel a:hover {
    background: #f0f1f3;
    border-radius: 5px;
    padding-left: 10px;
}

/* ----------------------------------------------------
   SIDEBAR LIGHT GREY
---------------------------------------------------- */

/* Remove all lines from sidebar */
.main-sidebar {
    background: var(--sidebar-bg) !important;
    border-right: none !important;
    box-shadow: none !important;
    background-image: none !important;
}

/* Remove AdminLTE's built-in thin vertical shadow line */
.main-sidebar::before {
    content: none !important;
    display: none !important;
    border: none !important;
    box-shadow: none !important;
}

/* Some AdminLTE versions use ::after instead */
.main-sidebar::after {
    content: none !important;
    display: none !important;
    border: none !important;
    box-shadow: none !important;
}
.nav-sidebar .nav-link {
    color: var(--text-dark) !important;
}

.nav-sidebar .nav-link.active,
.nav-sidebar .nav-link:hover {
    background: rgba(0,0,0,0.07);
    color: var(--text-dark) !important;
    border-radius: 6px;
}

/* Sidebar user */
.user-panel .info a {
    color: var(--text-dark) !important;
}

/* ----------------------------------------------------
   RIGHT SIDE NAVBAR ICONS
---------------------------------------------------- */
.navbar-right .nav-link {
    color: var(--text-dark) !important;
}

/* Chat badge */
.nav-badge {
    background: #e74c3c;
    color: white;
    font-size: 11px;
    padding: 2px 6px;
    border-radius: 10px;
}

</style>

<!-- NAVBAR -->
<nav class="main-header navbar navbar-expand" role="navigation">
    <!-- Left: brand/logo (L2) -->


    <!-- Center: Mega-menu / Teacher items -->
    <div class="navbar-center">
        @auth
        @if (Auth::user()->user_type == 1)
            {{-- ADMIN: Mega-menu categories --}}
            {{-- Academics --}}
            <div class="nav-item">
                <a class="nav-link mega-toggle @if(Request::segment(2) == 'class' || Request::segment(2) == 'subject' || Request::segment(2) == 'assign_subject' || Request::segment(2) == 'assign_class_teacher' || Request::segment(2) == 'class_timetable') active @endif" href="javascript:;">
                    <i class="nav-icon fas fa-table"></i> Academics <i class="fas fa-angle-down" style="font-size:0.8em;margin-left:6px;color:var(--muted)"></i>
                </a>
                <div class="mega-panel">
                    <div class="col">
                        <h4 style="margin:0 0 6px 0;">Academics</h4>
                        <a href="{{ url('admin/class/list') }}" class="@if (Request::segment(2) == 'class') active @endif">Class</a>
                        <a href="{{ url('admin/subject/list') }}" class="@if (Request::segment(2) == 'subject') active @endif">Subject</a>
                        <a href="{{ url('admin/class_timetable/list') }}" class="@if (Request::segment(2) == 'class_timetable') active @endif">Class Timetable</a>
                        <a href="{{ url('admin/assign_class_teacher/list') }}" class="@if (Request::segment(2) == 'assign_class_teacher') active @endif">Assign Class Teacher</a>
                        <a href="{{ url('admin/assign_subject/list') }}" class="@if (Request::segment(2) == 'assign_subject') active @endif">Assign Subject</a>
                    </div>
                    <div class="col">
                        <h4 style="margin:0 0 6px 0;">Quick Links</h4>
                        <a href="{{ url('admin/student/list') }}" class="@if (Request::segment(2) == 'student') active @endif">Student</a>
                        <a href="{{ url('admin/teacher/list') }}" class="@if (Request::segment(2) == 'teacher') active @endif">Teacher</a>
                        <a href="{{ url('admin/admin/list') }}" class="@if (Request::segment(2) == 'admin') active @endif">Admin</a>
                        <a href="{{ url('admin//list') }}" class="@if (Request::segment(2) == 'parent') active @endif">Parent</a>
                    </div>
                </div>
            </div>

            {{-- Examination --}}
            <div class="nav-item">
                <a class="nav-link mega-toggle @if(Request::segment(2) == 'examination') active @endif" href="javascript:;">
                    <i class="nav-icon fas fa-pen"></i> Examination <i class="fas fa-angle-down" style="font-size:0.8em;margin-left:6px;color:var(--muted)"></i>
                </a>
                <div class="mega-panel">
                    <div class="col">
                        <h4 style="margin:0 0 6px 0;">Examination</h4>
                        <a href="{{ url('admin/examination/exam/list') }}" class="@if (Request::segment(2) == 'exam') active @endif">Exam List</a>
                        <a href="{{ url('admin/examination/exam_schedule') }}" class="@if (Request::segment(2) == 'exam_schedule') active @endif">Exam Schedule</a>
                        <a href="{{ url('admin/examination/marks_register') }}" class="@if (Request::segment(2) == 'exam_schedule') active @endif">Marks Register</a>
                        <a href="{{ url('admin/examination/marks_grade') }}" class="@if (Request::segment(2) == 'marks_grade') active @endif">Marks Grade</a>
                    </div>
                    <div class="col">
                        <h4 style="margin:0 0 6px 0;">Reports</h4>
                        <a href="{{ url('admin/examination/marks_register') }}">Generate Report</a>
                    </div>
                </div>
            </div>

            {{-- Attendance --}}
            <div class="nav-item">
                <a class="nav-link mega-toggle @if(Request::segment(2) == 'attendance') active @endif" href="javascript:;">
                    <i class="nav-icon fas fa-user-check"></i> Attendance <i class="fas fa-angle-down" style="font-size:0.8em;margin-left:6px;color:var(--muted)"></i>
                </a>
                <div class="mega-panel">
                    <div class="col">
                        <h4 style="margin:0 0 6px 0;">Attendance</h4>
                        <a href="{{ url('admin/attendance/student') }}" class="@if (Request::segment(2) == 'student') active @endif">Student Attendance</a>
                        <a href="{{ url('admin/attendance/report') }}" class="@if (Request::segment(2) == 'report') active @endif">Attendance Report</a>
                    </div>
                    <div class="col">
                        <h4 style="margin:0 0 6px 0;">Tools</h4>
                        <a href="{{ url('admin/attendance/student') }}">Bulk Import</a>
                    </div>
                </div>
            </div>

            {{-- Communicate --}}
            <div class="nav-item">
                <a class="nav-link mega-toggle @if(Request::segment(2) == 'communicate') active @endif" href="javascript:;">
                    <i class="nav-icon fas fa-bullhorn"></i> Communicate <i class="fas fa-angle-down" style="font-size:0.8em;margin-left:6px;color:var(--muted)"></i>
                </a>
                <div class="mega-panel">
                    <div class="col">
                        <h4 style="margin:0 0 6px 0;">Communicate</h4>
                        <a href="{{ url('admin/communicate/notice_board') }}" class="@if (Request::segment(2) == 'notice_board') active @endif">Notice Board</a>
                        <a href="{{ url('admin/communicate/send_email') }}" class="@if (Request::segment(2) == 'send_email') active @endif">Send Email</a>
                    </div>
                    <div class="col">
                        <h4 style="margin:0 0 6px 0;">Broadcast</h4>
                        <a href="{{ url('admin/communicate/send_email') }}">Compose Message</a>
                    </div>
                </div>
            </div>

            {{-- Homework --}}
            <div class="nav-item">
                <a class="nav-link mega-toggle @if(Request::segment(2) == 'homework') active @endif" href="javascript:;">
                    <i class="nav-icon fas fa-book"></i> Homework <i class="fas fa-angle-down" style="font-size:0.8em;margin-left:6px;color:var(--muted)"></i>
                </a>
                <div class="mega-panel">
                    <div class="col">
                        <h4 style="margin:0 0 6px 0;">Homework</h4>
                        <a href="{{ url('admin/homework/homework') }}" class="@if (Request::segment(2) == 'homework') active @endif">Homework</a>
                        <a href="{{ url('admin/homework/homework_report') }}" class="@if (Request::segment(2) == 'homework_report') active @endif">Homework Report</a>
                    </div>
                    <div class="col">
                        <h4 style="margin:0 0 6px 0;">Management</h4>
                        <a href="{{ url('admin/homework/homework') }}">Create Assignment</a>
                    </div>
                </div>
            </div>

            {{-- Fees Collection --}}
            <div class="nav-item">
                <a class="nav-link mega-toggle @if(Request::segment(2) == 'fees_collection') active @endif" href="javascript:;">
                    <i class="nav-icon fas fa-wallet"></i> Fees Collection <i class="fas fa-angle-down" style="font-size:0.8em;margin-left:6px;color:var(--muted)"></i>
                </a>
                <div class="mega-panel">
                    <div class="col">
                        <h4 style="margin:0 0 6px 0;">Fees</h4>
                        <a href="{{ url('admin/fees_collection/collect_fees') }}" class="@if (Request::segment(2) == 'collect_fees') active @endif">Collect Fees</a>
                        <a href="{{ url('admin/fees_collection/collect_fees_report') }}" class="@if (Request::segment(2) == 'collect_fees_report') active @endif">Fees Collection Report</a>
                    </div>
                    <div class="col">
                        <h4 style="margin:0 0 6px 0;">Payments</h4>
                        <a href="{{ url('admin/fees_collection/collect_fees') }}">Payment Settings</a>
                    </div>
                </div>
            </div>
        @elseif (Auth::user()->user_type == 2)
            {{-- TEACHER: show teacher items directly as center nav items (T2) --}}
            <div class="nav-item">
                <a href="{{ url('teacher/my_class_subject') }}" class="nav-link">
                    <i class="fas fa-chalkboard-teacher"></i> My Class & Subject
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ url('teacher/my_student') }}" class="nav-link">
                    <i class="fas fa-users"></i> My Student
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ url('teacher/my_exam_timetable') }}" class="nav-link">
                    <i class="fas fa-calendar-alt"></i> My Exam Timetable
                </a>
            </div>

            <div class="nav-item">
                    <a href="{{ url('teacher/my_calendar') }}" class="nav-link">
                    <i class="fas fa-calendar"></i> My Class Calendar
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ url('teacher/marks_register') }}" class="nav-link">
                    <i class="fas fa-marker"></i> Marks Register
                </a>
            </div>

            <div class="nav-item center-dropdown">
                <a class="nav-link @if(Request::segment(2) == 'attendance') active @endif" href="javascript:;" ><i class="nav-icon fas fa-user-check"  ></i> Attendance <i class="fas fa-angle-down" style="font-size:0.8em;margin-left:6px;color:var(--muted)"></i> </a>
                <div class="dropdown-panel">
                    <a href="{{ url('teacher/attendance/student') }}" class="@if (Request::segment(2) == 'student') active @endif">Student Attendance</a>
                    <a href="{{ url('teacher/attendance/report') }}" class="@if (Request::segment(2) == 'report') active @endif">Attendance Report</a>
                </div>
            </div>

            <div class="nav-item center-dropdown">
                <a class="nav-link @if(Request::segment(2) == 'homework') active @endif" href="javascript:;"><i class="nav-icon fas fa-book"></i> Homework <i class="fas fa-angle-down" style="font-size:0.8em;margin-left:6px;color:var(--muted)"></i></a>
                <div class="dropdown-panel">
                    <a href="{{ url('teacher/homework/homework') }}" class="@if (Request::segment(2) == 'homework') active @endif">Homework</a>
                    <a href="{{ url('teacher/homework/submitted') }}" class="@if (Request::segment(2) == 'submitted') active @endif">Submitted Homework</a>
                </div>
            </div>

            <div class="nav-item">
                <a href="{{ url('teacher/my_notice_board') }}" class="nav-link @if (Request::segment(2) == 'my_notice_board') active @endif"> <i class="nav-icon fas fa-bullhorn"></i> My Notice Board</a>
            </div>



    @elseif (Auth::user()->user_type == 3)
            {{-- STUDENT: show student items directly as center nav items (S2) --}}
                <div class="nav-item">
                    <a href="{{ url('student/my_homework') }}" class="nav-link">
                        <i class="nav-icon fas fa-book-open"></i> My Homework
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ url('student/my_submitted_homework') }}" class="nav-link">
                        <i class="nav-icon fas fa-paper-plane"></i> My Submitted Homework
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ url('student/my_timetable_compact') }}" class="nav-link">
                        <i class="nav-icon fas fa-calendar-alt"></i> My Timetable
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ url('student/my_exam_timetable') }}" class="nav-link">
                        <i class="nav-icon fas fa-calendar-check"></i> My Exam Timetable
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ url('student/my_exam_result') }}" class="nav-link">
                        <i class="nav-icon fas fa-poll"></i> My Exam Result
                    </a>
                </div>

            @endif

    </div>

    <!-- Right: chat icon, user -->
    <ul class="navbar-nav ml-auto navbar-right">
        @php
            $AllChatUserCount = App\Models\ChatModel::getAllChatUserCount();
        @endphp

        <li class="nav-item">
            <a class="nav-link" href="{{ url('chat') }}" title="Chat">
                <i class="fa fa-comments" style="color:var(--light-text)"></i>
                <span class="nav-badge">{{ !empty($AllChatUserCount) ? $AllChatUserCount : '' }}</span>
            </a>
        </li>

        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" style="display:flex;align-items:center;gap:8px;">
                <img src="{{ Auth::user()->getProfileDirect() }}" alt="{{ Auth::user()->name }}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
                <span style="color:var(--light-text)">{{ Auth::user()->name }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right" style="min-width:180px;">
                <a href="{{ url('logout') }}" class="dropdown-item">Logout</a>
                <a href="{{ url((Auth::user()->user_type == 1 ? 'admin/account' : (Auth::user()->user_type == 2 ? 'teacher/account' : (Auth::user()->user_type == 3 ? 'student/account' : 'parent/account')))) }}" class="dropdown-item">My Account</a>
            </div>
        </li>
    </ul>
</nav>

<!-- SIDEBAR -->
<aside class="main-sidebar elevation-4">
    <!-- Brand Logo -->
    <a href="javascript:;" class="brand-link text-center">
        @if (!empty($getHeaderSetting->getLogo()))
            <img src="{{ $getHeaderSetting->getLogo() }}" style="height: 60px; border-radius: 5px;">
        @else
            <span class="brand-text font-weight-light" style="font-weight: bold !important; font-size: 20px;">
                School
            </span>
        @endif
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{Auth::user()->getProfileDirect()}}" class="img-circle elevation-2" alt="{{Auth::user()->name}}">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{Auth::user()->name}}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            {{-- keep the original nav list structure, but remove big admin/teacher blocks as requested --}}
            <ul class="nav nav-pills nav-sidebar flex-column" role="menu" data-accordion="false">
                @if (Auth::user()->user_type == 1)
                    {{-- ADMIN: keep base items, remove the large grouped menus (moved to navbar) --}}
                    <li class="nav-item">
                        <a href="{{ url('admin/dashboard') }}" class="nav-link @if (Request::segment(2) == 'dashboard') active @endif">
                            <i class="fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/admin/list') }}" class="nav-link @if (Request::segment(2) == 'admin') active @endif">
                            <i class="fas fa-user-shield"></i>
                            <p>Admin</p>
                        </a>
                    </li>



                    <li class="nav-item">
                        <a href="{{ url('admin/student/list') }}" class="nav-link @if (Request::segment(2) == 'student') active @endif">
                            <i class="fas fa-user-graduate"></i>
                            <p>Student</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/teacher/list') }}" class="nav-link @if (Request::segment(2) == 'teacher') active @endif">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <p>Teacher</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/parent/list') }}" class="nav-link @if (Request::segment(2) == 'parent') active @endif">
                            <i class="fas fa-users"></i>
                            <p>Parent</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/slide/list') }}" class="nav-link @if (Request::segment(2) == 'slide') active @endif">
                            <i class="fas fa-images"></i>
                            <p>Slide</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/rubric/list') }}" class="nav-link @if (Request::segment(2) == 'rubric') active @endif">
                            <i class="fas fa-clipboard-list"></i>
                            <p>Rubric</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/about') }}" class="nav-link @if (Request::segment(2) == 'about') active @endif">
                            <i class="fas fa-info-circle"></i>
                            <p>About</p>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a href="{{ url('admin/contact-messages') }}" class="nav-link @if (Request::segment(2) == 'contact-messages') active @endif">
                            <i class="fas fa-envelope-open-text"></i>
                            <p>Contact Messages</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/change_password') }}" class="nav-link @if (Request::segment(2) == 'change_password') active @endif">
                            <i class="fas fa-key"></i>
                            <p>Change Password</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/account') }}" class="nav-link @if (Request::segment(2) == 'account') active @endif">
                            <i class="fas fa-user-circle"></i>
                            <p>My Account</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/setting') }}" class="nav-link @if (Request::segment(2) == 'setting') active @endif">
                            <i class="fas fa-cogs"></i>
                            <p>Setting</p>
                        </a>
                    </li>

                @elseif (Auth::user()->user_type == 2)

                <li class="nav-item">
                    <a href="{{ url('teacher/dashboard') }}" class="nav-link @if (Request::segment(2) == 'dashboard') active @endif">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('teacher/rubric/list') }}" class="nav-link @if (Request::segment(2) == 'rubric') active @endif">
                        <i class="nav-icon fas fa-clipboard-check"></i>
                        <p>Rubric</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('teacher/change_password') }}" class="nav-link @if (Request::segment(2) == 'change_password') active @endif">
                        <i class="nav-icon fas fa-key"></i>
                        <p>Change Password</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('teacher/account') }}" class="nav-link @if (Request::segment(2) == 'account') active @endif">
                        <i class="nav-icon fas fa-user-circle"></i>
                        <p>My Account</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('logout') }}" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>







                @elseif (Auth::user()->user_type == 3)
                    {{-- STUDENT: keep entire original student menu as before --}}
                    <li class="nav-item">
                        <a href="{{ url('student/dashboard') }}" class="nav-link @if (Request::segment(2) == 'dashboard') active @endif">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('student/my_subject') }}" class="nav-link @if (Request::segment(2) == 'my_subject') active @endif">
                            <i class="nav-icon fas fa-book"></i>
                            <p>My Subject</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('student/my_calendar') }}" class="nav-link @if (Request::segment(2) == 'my_calendar') active @endif">
                            <i class="nav-icon fas fa-calendar"></i>
                            <p>My Calendar</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('student/my_attendance') }}" class="nav-link @if (Request::segment(2) == 'my_attendance') active @endif">
                            <i class="nav-icon fas fa-user-check"></i>
                            <p>My Attendance</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('student/fees_collection') }}" class="nav-link @if (Request::segment(2) == 'fees_collection') active @endif">
                            <i class="nav-icon fas fa-money-bill-wave"></i>
                            <p>Fees Collection</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('student/my_notice_board') }}" class="nav-link @if (Request::segment(2) == 'my_notice_board') active @endif">
                            <i class="nav-icon fas fa-bullhorn"></i>
                            <p>My Notice Board</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('student/my_teacher') }}" class="nav-link @if (Request::segment(2) == 'my_teacher') active @endif">
                            <i class="nav-icon fas fa-chalkboard-teacher"></i>
                            <p>My Teacher</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('student/change_password') }}" class="nav-link @if (Request::segment(2) == 'change_password') active @endif">
                            <i class="nav-icon fas fa-key"></i>
                            <p>Change Password</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('student/account') }}" class="nav-link @if (Request::segment(2) == 'account') active @endif">
                            <i class="nav-icon fas fa-user-circle"></i>
                            <p>My Account</p>
                        </a>
                    </li>


                @elseif (Auth::user()->user_type == 4)
                    {{-- PARENT --}}
                    <li class="nav-item">
                        <a href="{{ url('parent/dashboard') }}" class="nav-link @if (Request::segment(2) == 'dashboard') active @endif">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('parent/change_password') }}" class="nav-link @if (Request::segment(2) == 'change_password') active @endif">
                            <i class="nav-icon fas fa-key"></i>
                            <p>Change Password</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('parent/account') }}" class="nav-link @if (Request::segment(2) == 'account') active @endif">
                            <i class="nav-icon fas fa-user-circle"></i>
                            <p>My Account</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('parent/my_student') }}" class="nav-link @if (Request::segment(2) == 'my_student') active @endif">
                            <i class="nav-icon fas fa-child"></i>
                            <p>My Student</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('parent/my_notice_board') }}" class="nav-link @if (Request::segment(2) == 'my_notice_board') active @endif">
                            <i class="nav-icon fas fa-bullhorn"></i>
                            <p>My Notice Board</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('parent/my_student_notice_board') }}" class="nav-link @if (Request::segment(2) == 'my_student_notice_board') active @endif">
                            <i class="nav-icon fas fa-clipboard-list"></i>
                            <p>My Student Notice Board</p>
                        </a>
                    </li>

                @endif

                {{-- Common Logout --}}

            @endauth
        </nav>
    </div>
</aside>
<script>

document.querySelectorAll('.mega-toggle').forEach(btn => {

    btn.addEventListener('click', function(e) {
        e.preventDefault();

        let parent = this.closest('.nav-item');

        // close all other mega menus
        document.querySelectorAll('.nav-item.open').forEach(item => {
            if (item !== parent) item.classList.remove('open');
        });

        // toggle current one
        parent.classList.toggle('open');
    });

});


document.addEventListener('click', function(e) {
    if (!e.target.closest('.nav-item')) {
        document.querySelectorAll('.nav-item.open').forEach(item => item.classList.remove('open'));
    }
});

// TEACHER DROPDOWN (Attendance, Homework)
document.querySelectorAll('.center-dropdown > .nav-link').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();

        let parent = this.closest('.center-dropdown');

        // close all other dropdowns
        document.querySelectorAll('.center-dropdown.open').forEach(item => {
            if (item !== parent) item.classList.remove('open');
        });

        parent.classList.toggle('open');
    });
});

// close dropdowns when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.center-dropdown')) {
        document.querySelectorAll('.center-dropdown.open')
                .forEach(item => item.classList.remove('open'));
    }
});



</script>
