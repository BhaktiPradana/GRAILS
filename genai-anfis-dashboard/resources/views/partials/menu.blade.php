<div id="sidebar" class="c-sidebar c-sidebar-fixed c-sidebar-lg-show">

    <div class="c-sidebar-brand d-md-down-none">
        <a class="c-sidebar-brand-full h4" href="#">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="py-2" style="height: 60px; margin-right: 10px;">

            {{ trans('panel.site_title') }}
        </a>
    </div>

    <ul class="c-sidebar-nav">
        <li class="c-sidebar-nav-item">
            <a href="{{ route("admin.home") }}" class="c-sidebar-nav-link">
                <i class="c-sidebar-nav-icon fas fa-fw fa-tachometer-alt">

                </i>
                {{ trans('global.dashboard') }}
            </a>
        </li>
        <li class="c-sidebar-nav-title">Master Data</li>
        @can('user_management_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/permissions*") ? "c-show" : "" }} {{ request()->is("admin/roles*") ? "c-show" : "" }} {{ request()->is("admin/users*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-users c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.userManagement.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('permission_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.permissions.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/permissions") || request()->is("admin/permissions/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-unlock-alt c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.permission.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('role_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.roles.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/roles") || request()->is("admin/roles/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-briefcase c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.role.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('user_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.users.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/users") || request()->is("admin/users/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-user c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.user.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('master_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/technicians*") ? "c-show" : "" }} {{ request()->is("admin/machines*") ? "c-show" : "" }} {{ request()->is("admin/test-parameters*") ? "c-show" : "" }} {{ request()->is("admin/failures*") ? "c-show" : "" }} {{ request()->is("admin/solutions*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-database c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.master.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('technician_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.technicians.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/technicians") || request()->is("admin/technicians/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-user-shield c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.technician.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('machine_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.machines.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/machines") || request()->is("admin/machines/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-th-large c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.machine.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('test_parameter_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.test-parameters.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/test-parameters") || request()->is("admin/test-parameters/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-vial c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.testParameter.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('failure_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.failures.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/failures") || request()->is("admin/failures/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-exclamation c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.failure.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('solution_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.solutions.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/solutions") || request()->is("admin/solutions/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-check c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.solution.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        <li class="c-sidebar-nav-title">Transactional</li>
        @can('transaction_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/production-plans*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-table c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.transaction.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('production_plan_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.production-plans.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/production-plans") || request()->is("admin/production-plans/*") ? "c-active" : "" }}">
                                <i class="fa-fw far fa-calendar-alt c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.productionPlan.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('me_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/test-plans*") ? "c-show" : "" }} {{ request()->is("admin/test-runs*") ? "c-show" : "" }} {{ request()->is("admin/test-run-results*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-vials c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.me.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('test_plan_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.test-plans.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/test-plans") || request()->is("admin/test-plans/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-monument c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.testPlan.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('test_run_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.test-runs.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/test-runs") || request()->is("admin/test-runs/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-play-circle c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.testRun.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('test_run_result_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.test-run-results.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/test-run-results") || request()->is("admin/test-run-results/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-file c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.testRunResult.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        <li class="c-sidebar-nav-title">Utilities</li>
        @can('util_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/llm-vector-histories*") ? "c-show" : "" }} {{ request()->is("admin/llm-responses*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-toolbox c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.util.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('llm_vector_history_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.llm-vector-histories.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/llm-vector-histories") || request()->is("admin/llm-vector-histories/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-history c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.llmVectorHistory.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('llm_response_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.llm-responses.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/llm-responses") || request()->is("admin/llm-responses/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-undo-alt c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.llmResponse.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('dataset_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/dataset-parameters*") ? "c-show" : "" }} {{ request()->is("admin/dataset-parameter-values*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-database c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.dataset.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('dataset_parameter_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.dataset-parameters.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/dataset-parameters") || request()->is("admin/dataset-parameters/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-parking c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.datasetParameter.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('dataset_parameter_value_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.dataset-parameter-values.index") }}"
                               class="c-sidebar-nav-link {{ request()->is("admin/dataset-parameter-values") || request()->is("admin/dataset-parameter-values/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-book c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.datasetParameterValue.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('setting_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.settings.index") }}"
                   class="c-sidebar-nav-link {{ request()->is("admin/settings") || request()->is("admin/settings/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.setting.title') }}
                </a>
            </li>
        @endcan
        @if(file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php')))
            @can('profile_password_edit')
                <li class="c-sidebar-nav-item">
                    <a class="c-sidebar-nav-link {{ request()->is('profile/password') || request()->is('profile/password/*') ? 'c-active' : '' }}"
                       href="{{ route('profile.password.edit') }}">
                        <i class="fa-fw fas fa-key c-sidebar-nav-icon">
                        </i>
                        {{ trans('global.change_password') }}
                    </a>
                </li>
            @endcan
        @endif
        <li class="c-sidebar-nav-item">
            <a href="#" class="c-sidebar-nav-link"
               onclick="event.preventDefault(); document.getElementById('logoutform').submit();">
                <i class="c-sidebar-nav-icon fas fa-fw fa-sign-out-alt">

                </i>
                {{ trans('global.logout') }}
            </a>
        </li>
    </ul>

</div>
