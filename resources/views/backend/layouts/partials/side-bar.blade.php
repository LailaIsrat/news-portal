@php
    use App\Manager\Constants\SidebarManager;
    use App\Manager\Constants\PermissionManager;
    use App\Models\RoleExtended;
@endphp

<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion theme-gradient-sidebar" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Core</div>

                <a class="nav-link {!! SidebarManager::isLinkActive('dashboard') ? 'active' : '' !!}" href="{{ route('dashboard') }}">
                    <div class="sb-nav-link-icon">
                        <i class="fa-solid fa-chart-line icon-color"></i>
                    </div>
                    Dashboard
                </a>


                <div class="sb-sidenav-menu-heading">Interface</div>

                {{-- review --}}
                {{-- @if (PermissionManager::canAccessModule('review'))
                    <a class="nav-link {!! SidebarManager::isLinkActive('review') ? 'active' : '' !!}" href="{{ route('review.index') }}">
                        <div class="sb-nav-link-icon">
                            <i class="ri-feedback-line icon-color"></i>
                        </div>
                        Reviews
                    </a>
                @endif --}}

                {{-- Role & Permissions (Super Admin Only) --}}
                {{-- @if (auth()->user()->hasRole('Super Admin')) --}}
                @if (auth()->user()->hasRole(RoleExtended::ROLE_SUPER_ADMIN))
                    <div>
                        <a class="nav-link {!! SidebarManager::isLinkActive('roleDependency') ? 'active' : 'collapsed' !!}" href="#" data-bs-toggle="collapse"
                            data-bs-target="#collapseLayoutsRoleDependency" aria-expanded="{!! SidebarManager::isSectionActive('roleDependency') ? 'true' : 'false' !!}"
                            aria-controls="collapseLayoutsRoleDependency">
                            <div class="sb-nav-link-icon">
                                <i class="ri-accessibility-line icon-color"></i>
                            </div>
                            Role & Permissions
                            <div class="sb-sidenav-collapse-arrow">
                                <i class="fas fa-angle-down"></i>
                            </div>
                        </a>

                        <div class="collapse {!! SidebarManager::isLinkActive('roleDependency') ? 'show' : '' !!}" id="collapseLayoutsRoleDependency"
                            aria-labelledby="headingThree" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link {!! SidebarManager::isLinkActive('role') ? 'active' : '' !!}" href="{{ route('role.index') }}">
                                    Roles
                                </a>
                                <a class="nav-link {!! SidebarManager::isLinkActive('role-assign') ? 'active' : '' !!}" href="{{ route('role-assign') }}"></i>
                                    Assign Roles
                                </a>
                                <a class="nav-link {!! SidebarManager::isLinkActive('role-permission') ? 'active' : '' !!}" href="{{ route('role-permission.index') }}">
                                    Role Permissions
                                </a>
                            </nav>
                        </div>
                    </div>
                @endif

                @if (auth()->user()->hasRole(RoleExtended::ROLE_SUPER_ADMIN) || PermissionManager::canAccessModule('social-media') || PermissionManager::canAccessModule('tag') || PermissionManager::canAccessModule('reaction'))
                    <div>
                        <a class="nav-link {!! SidebarManager::isLinkActive('pre-requisite') ? 'active' : 'collapsed' !!}"
                            href="#" data-bs-toggle="collapse" data-bs-target="#collapsePreRequisite"
                            aria-expanded="{!! SidebarManager::isSectionActive('pre-requisite') ? 'true' : 'false' !!}"
                            aria-controls="collapsePreRequisite">
                            <div class="sb-nav-link-icon"><i class="ri-list-settings-line icon-color"></i></div>
                            Pre-requisite
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse {!! SidebarManager::isLinkActive('pre-requisite') ? 'show' : '' !!}"
                            id="collapsePreRequisite" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                @if (auth()->user()->hasRole(RoleExtended::ROLE_SUPER_ADMIN) || PermissionManager::canAccessModule('social-media'))
                                    <a class="nav-link {!! SidebarManager::isLinkActive('social-media') ? 'active' : '' !!}"
                                        href="{{ route('social-media.index') }}">Social Media</a>
                                @endif
                                @if (auth()->user()->hasRole(RoleExtended::ROLE_SUPER_ADMIN) || PermissionManager::canAccessModule('tag'))
                                    <a class="nav-link {!! SidebarManager::isLinkActive('tag') ? 'active' : '' !!}"
                                        href="{{ route('tag.index') }}">Tag</a>
                                @endif
                                @if (auth()->user()->hasRole(RoleExtended::ROLE_SUPER_ADMIN) || PermissionManager::canAccessModule('reaction'))
                                    <a class="nav-link {!! SidebarManager::isLinkActive('reaction') ? 'active' : '' !!}"
                                        href="{{ route('reaction.index') }}">Reaction</a>
                                @endif
                            </nav>
                        </div>
                    </div>
                @endif

                {{-- ACCESSORY --}}
                {{-- @if (PermissionManager::canAccessModule('settings') || PermissionManager::canAccessModule('social-media') || PermissionManager::canAccessModule('country') || PermissionManager::canAccessModule('page') || PermissionManager::canAccessModule('newsletter'))
                    <div>
                        <a class="nav-link {!! SidebarManager::isLinkActive('accessoryDependency') ? 'active' : 'collapsed' !!}" href="#" data-bs-toggle="collapse"
                            data-bs-target="#collapseLayoutsAccessoryDependency" aria-expanded="{!! SidebarManager::isSectionActive('accessoryDependency') ? 'true' : 'false' !!}"
                            aria-controls="collapseLayoutsAccessoryDependency">
                            <div class="sb-nav-link-icon">
                                <i class="ri-emphasis icon-color"></i>
                            </div>
                            Accessories
                            <div class="sb-sidenav-collapse-arrow">
                                <i class="fas fa-angle-down"></i>
                            </div>
                        </a>

                        <div class="collapse {!! SidebarManager::isLinkActive('accessoryDependency') ? 'show' : '' !!}" id="collapseLayoutsAccessoryDependency"
                            aria-labelledby="headingFour" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                @if (PermissionManager::canAccessModule('page'))
                                    <a class="nav-link {!! SidebarManager::isLinkActive('page') ? 'active' : '' !!}"
                                        href="{{ route('page.index') }}">Page</a>
                                @endif

                                @if (PermissionManager::canAccessModule('newsletter'))
                                    <a class="nav-link {!! SidebarManager::isLinkActive('newsletter') ? 'active' : '' !!}"
                                        href="{{ route('newsletter.index') }}">Newsletter</a>
                                @endif

                                @if (PermissionManager::canAccessModule('social-media'))
                                    <a class="nav-link {!! SidebarManager::isLinkActive('social-media') ? 'active' : '' !!}"
                                        href="{{ route('social-media.index') }}">Social Media</a>
                                @endif

                                @if (PermissionManager::canAccessModule('country'))
                                    <a class="nav-link {!! SidebarManager::isLinkActive('country') ? 'active' : '' !!}"
                                        href="{{ route('country.index') }}">Country</a>
                                @endif

                                @if (PermissionManager::canAccessModule('settings'))
                                    <a class="nav-link {!! SidebarManager::isLinkActive('settings') ? 'active' : '' !!}"
                                        href="{{ route('settings.index') }}">Setting</a>
                                @endif
                            </nav>
                        </div>
                    </div>
                @endif --}}


            </div>
        </div>
        <div class="sb-sidenav-footer">
            <p>V: {{ env('APP_VERSION') }}</p>
        </div>
    </nav>
</div>
