<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-light-success elevation-4">
    <!-- Brand Logo -->
    {{-- <a href="#" class="brand-link"> --}}
    {{-- <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE 3</span> --}}
    {{-- </a> --}}

    <!-- Sidebar -->
    <div class="sidebar mt-0">
        <!-- Sidebar user panel (optional) -->
        <div class="pb-3 d-flex text-center justify-content-center position-relative mt-n1 mt-3">
            <div class="">
                <img src="{{ asset('images/pnac2.png') }}" class="img-circle" width="150px" alt="Logo">
            </div>
            <div class="info">
                {{-- <a href="#" class="d-block">Pnac SuperAdmin</a> --}}
            </div>
        </div>

        <!-- SidebarSearch Form -->
        {{-- <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div> --}}

        <!-- Sidebar Menu -->
        <nav class="mt-0">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt text-sm"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>

                </li>


                {{-- application --}}
                @can('view application')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('application*') ? 'active' : '' }}">
                        {{-- <i class="nav-icon fas fa-edit"></i> --}}
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            Application
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('category.filter', ['category' => 'Pending']) }}" class="nav-link {{ request()->is('category-filter/Pending') ? 'active' : '' }}">
                            {{-- <a href="{{ route('application.index') }}" class="nav-link {{ request()->is('application*') ? 'active' : '' }}"> --}}
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Application</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                @can('view cab user')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('user*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-user text-sm"></i>
                        <p>
                            CAB User
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('user.index') }}" class="nav-link {{ request()->is('user*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All User</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                <!-- finfing -->
                @can('Finding')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('Finding*') ? 'active' : '' }}">
                        {{-- <i class="nav-icon fas fa-edit"></i> --}}
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            Finding
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('dashboard.finding') }}" class="nav-link {{ request()->is('Finding*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Finding</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                <!-- end finfing -->
                
                <!-- Standard Clauses -->
                @can('Standard Clauses')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('standard-clauses*') ? 'active' : '' }}">
                        {{-- <i class="nav-icon fas fa-edit"></i> --}}
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            Standard Clauses
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('dashboard.standardClauses') }}" class="nav-link {{ request()->is('standard-clauses*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Standard Clauses</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                <!-- end Standard Clauses -->
                
                <!-- NC grading -->
                @can('NC grading')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('nc-grading*') ? 'active' : '' }}">
                        {{-- <i class="nav-icon fas fa-edit"></i> --}}
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            NC Grading
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('dashboard.ncGrading') }}" class="nav-link {{ request()->is('nc-grading*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All NC Grading</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                <!-- end NC grading -->
                
                <!-- Referral Clauses -->
                @can('Referral Clauses')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('Referral-Clauses*') ? 'active' : '' }}">
                        {{-- <i class="nav-icon fas fa-edit"></i> --}}
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            Referral Clauses
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('dashboard.referralClause') }}" class="nav-link {{ request()->is('Referral-Clauses*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Referral Clauses</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                <!-- end Referral Clauses -->
                
                @can('view scheme')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('scheme*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            Scheme
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('scheme.index') }}" class="nav-link {{ request()->is('scheme*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Scheme</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('sub-scheme.index') }}" class="nav-link {{ request()->is('sub-scheme*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Sub Scheme</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                @can('view document')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('document*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-file text-sm"></i>
                        <p>
                            Document
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('document.index') }}" class="nav-link {{ request()->is('document*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Documents</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                @can('view cab cycle')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('cab-cycle*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-arrows-spin text-sm"></i>
                        <p>
                            CAB Cycle
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('cab-cycle.index') }}" class="nav-link {{ request()->is('cab-cycle*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All CAB Cycle</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                @can('view assessment type')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('assessment-type*') ? 'active' : '' }}">
                        {{-- <i class="nav-icon fas fa-edit"></i> --}}
                        <i class="nav-icon fa-solid fa-font-awesome text-sm"></i>
                        <p>
                            Assessment Type
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('assessment-type.index') }}" class="nav-link {{ request()->is('assessment-type*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Assessment Type</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                @can('view application forms')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('application-forms*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            Application Forms
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('application-forms.index') }}" class="nav-link {{ request()->is('application-forms*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Application Forms</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                @can('view assessor')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('all-assessor*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-user text-sm"></i>
                        <p>
                            Assessor
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('all-assessor.index') }}" class="nav-link {{ request()->is('all-assessor*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Assessor</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan


                {{--  @can('view fillform clauses')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('fillform-clauses*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            FillForm Clauses
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('fillform-clauses.index') }}" class="nav-link {{ request()->is('fillform-clauses/index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All FillForm Clauses</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan  --}}

                {{--  @can('view standard clauses')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('standard*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            Standard Clauses
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('standard-clauses.index') }}" class="nav-link {{ request()->is('standard-clauses/index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Standard Clauses</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan  --}}

                @can('view invoice')
                {{-- <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('invoice*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            Invoice
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('invoice.index') }}" class="nav-link {{ request()->is('invoice/index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Invoice</p>
                            </a>
                        </li>
                    </ul>
                </li> --}}
                @endcan


                @can('view sub field')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('sub-field*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            Sub Field
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('sub-field.index') }}" class="nav-link {{ request()->is('sub-field/index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Sub Fields</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                @can('view testing field')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('testing-field*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            Testing Field
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('testing-field.index') }}" class="nav-link {{ request()->is('testing-field/index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Testing Fields</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                @can('view agenda')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('agenda*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            Agenda
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('agenda.index') }}" class="nav-link {{ request()->is('agenda/index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Agenda</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                {{-- @can('view technical cluster', 'view 9001 14001 45001','view main technical', 'view technical area', 'view 13485','view cluster','view category','view sub category')

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-table text-sm"></i>
                        <p>
                            Certification Scope
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        @can('view technical cluster', 'view 9001 14001 45001')

                            <li class="nav-item">
                                <a href="#" class="nav-link {{ request()->is('iaf-code/9001*') ? 'active' : '' }}">
                <i class="far fa-dot-circle nav-icon"></i>
                <p>
                    9001, 14001, 45001
                    <i class="fas fa-angle-left right"></i>
                </p>
                </a>

                <ul class="nav nav-treeview ms-3">
                    @can('view technical cluster')
                    <li class="nav-item">
                        <a href="{{ route('technical-cluster.index') }}" class="nav-link {{ request()->is('technical-cluster*') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Technical Cluster</p>
                        </a>
                    </li>
                    @endcan
                    @can('view 9001 14001 45001')
                    <li class="nav-item">
                        <a href="{{ route('iaf-code.index') }}" class="nav-link {{ request()->is('iaf-code*') ? 'active' : '' }}">
                            <i class="far fa-dot-circle nav-icon"></i>
                            <p>IAF Code</p>
                        </a>
                    </li>
                    @endcan
                </ul>
                </li>

                @endcan


                @can('view main technical', 'view technical area', 'view 13485')

                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('main-technical13485*') ? 'active' : '' }}{{ request()->is('technical-area*') ? 'active' : '' }}{{ request()->is('iaf-md9*') ? 'active' : '' }}">
                        <i class="far fa-dot-circle nav-icon"></i>
                        <p>
                            13485
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview ms-3">
                        @can('view main technical')
                        <li class="nav-item">
                            <a href="{{ route('main-technical13485.index') }}" class="nav-link {{ request()->is('main-technical13485*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Main Technical</p>
                            </a>
                        </li>
                        @endcan
                        @can('view technical area')
                        <li class="nav-item">
                            <a href="{{ route('technical-area.index') }}" class="nav-link {{ request()->is('technical-area*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Technical Area</p>
                            </a>
                        </li>
                        @endcan
                        @can('view 13485')
                        <li class="nav-item">
                            <a href="{{ route('iaf-md9.index') }}" class="nav-link {{ request()->is('iaf-md9*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>IAF MD9</p>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>

                @endcan


                @can('view cluster','view category','view sub category')

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="far fa-dot-circle nav-icon"></i>
                        <p>
                            22000
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview ms-3">
                        @can('view cluster')
                        <li class="nav-item">
                            <a href="{{ route('cluster-22000.index') }}" class="nav-link {{ request()->is('cluster-22000*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Cluster</p>
                            </a>
                        </li>
                        @endcan
                        @can('view category')
                        <li class="nav-item">
                            <a href="{{ route('category-22000.index') }}" class="nav-link {{ request()->is('category-22000*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Category</p>
                            </a>
                        </li>
                        @endcan
                        @can('view sub category')
                        <li class="nav-item">
                            <a href="{{ route('sub-category-22000.index') }}" class="nav-link {{ request()->is('sub-category-22000*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Sub Category</p>
                            </a>
                        </li>
                        @endcan
                        <li class="nav-item">
                            <a href="{{ route('iaf-md16-22000.index') }}" class="nav-link {{ request()->is('iaf-md16-22000*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>IAF MD16</p>
                            </a>
                        </li>
                    </ul>
                </li>

                @endcan


            </ul>
            </li>
            @endcan --}}

            @if(
            auth()->user()->can('view technical cluster') ||
            auth()->user()->can('view 9001 14001 45001') ||
            auth()->user()->can('view main technical') ||
            auth()->user()->can('view technical area') ||
            auth()->user()->can('view 13485') ||
            auth()->user()->can('view cluster') ||
            auth()->user()->can('view category') ||
            auth()->user()->can('view sub category')
            )
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fa-solid fa-table text-sm"></i>
                    <p>
                        Certification Scope
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>

                <ul class="nav nav-treeview">
                    {{-- 9001, 14001, 45001 --}}
                    @if(
                    auth()->user()->can('view technical cluster') ||
                    auth()->user()->can('view 9001 14001 45001')
                    )
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="far fa-dot-circle nav-icon"></i>
                            <p>9001, 14001, 45001<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview ms-3">
                            @can('view technical cluster')
                            <li class="nav-item">
                                <a href="{{ route('technical-cluster.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>Technical Cluster
                                </a>
                            </li>
                            @endcan
                            @can('view 9001 14001 45001')
                            <li class="nav-item">
                                <a href="{{ route('iaf-code.index') }}" class="nav-link">
                                    <i class="far fa-dot-circle nav-icon"></i>IAF Code
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                    @endif

                    {{-- 13485 --}}
                    @if(
                    auth()->user()->can('view main technical') ||
                    auth()->user()->can('view technical area') ||
                    auth()->user()->can('view 13485')
                    )
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="far fa-dot-circle nav-icon"></i>
                            <p>13485<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview ms-3">
                            @can('view main technical')
                            <li class="nav-item">
                                <a href="{{ route('main-technical13485.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>Main Technical
                                </a>
                            </li>
                            @endcan
                            @can('view technical area')
                            <li class="nav-item">
                                <a href="{{ route('technical-area.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>Technical Area
                                </a>
                            </li>
                            @endcan
                            @can('view 13485')
                            <li class="nav-item">
                                <a href="{{ route('iaf-md9.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>IAF MD9
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                    @endif

                    {{-- 22000 --}}
                    @if(
                    auth()->user()->can('view cluster') ||
                    auth()->user()->can('view category') ||
                    auth()->user()->can('view sub category')
                    )
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="far fa-dot-circle nav-icon"></i>
                            <p>22000<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview ms-3">
                            @can('view cluster')
                            <li class="nav-item">
                                <a href="{{ route('cluster-22000.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>Cluster
                                </a>
                            </li>
                            @endcan
                            @can('view category')
                            <li class="nav-item">
                                <a href="{{ route('category-22000.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>Category
                                </a>
                            </li>
                            @endcan
                            @can('view sub category')
                            <li class="nav-item">
                                <a href="{{ route('sub-category-22000.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>Sub Category
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                    @endif

                </ul>
            </li>
            @endif



            {{-- @can('view iaf code')
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->is('iaf-code*') ? 'active' : '' }}">
            <i class="nav-icon fa-solid fa-table text-sm"></i>
            <p>
                Certification IAF Code
                <i class="fas fa-angle-left right"></i>
            </p>
            </a>
            <ul class="nav nav-treeview">

                <li class="nav-item">
                    <a href="{{ route('iaf-code.index') }}" class="nav-link {{ request()->is('iaf-code/index') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>IAF Codes</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('iaf-md9.index') }}" class="nav-link {{ request()->is('iaf-md9/index') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>IAF MD9</p>
                    </a>
                </li>
            </ul>
            </li>
            @endcan

            @can('view technical cluster')
            <li class="nav-item">
                <a href="#" class="nav-link {{ request()->is('technical-cluster*') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-table text-sm"></i>
                    <p>
                        Technical Cluster
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">

                    <li class="nav-item">
                        <a href="{{ route('technical-cluster.index') }}" class="nav-link {{ request()->is('technical-cluster/index') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Technical Clusters</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('main-technical13485.index') }}" class="nav-link {{ request()->is('main-technical13485/index') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Main Technical 13485</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('technical-area.index') }}" class="nav-link {{ request()->is('technical-area/index') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Technical Area</p>
                        </a>
                    </li>
                </ul>
            </li>
            @endcan --}}


            {{-- Permission --}}
            @can('view user')
            <li class="nav-item">
                <a href="#" class="nav-link {{ request()->is('permission*') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-user text-sm"></i>
                    <p>
                        Permission
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                @if(auth()->user()->hasRole('superadmin'))
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('permission.assign.index') }}" class="nav-link {{ request()->is('permission-assign*') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Assign Permission</p>
                        </a>
                    </li>
                </ul>
                @endif
                @if(auth()->user()->hasRole('superadmin'))
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('permission.index') }}" class="nav-link {{ request()->is('permission/*') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>All Permission</p>
                        </a>
                    </li>
                </ul>
                @endif
                @if(auth()->user()->hasRole('superadmin'))
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('role.index') }}" class="nav-link {{ request()->is('role*') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Role</p>
                        </a>
                    </li>
                </ul>
                @endif

                @can('view admin user')
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.user.index') }}" class="nav-link {{ request()->is('user*') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>All User</p>
                        </a>
                    </li>
                </ul>
                @endcan


            </li>
            @endcan
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
