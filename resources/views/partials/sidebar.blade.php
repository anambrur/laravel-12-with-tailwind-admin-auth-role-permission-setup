<aside :class="sidebarToggle ? 'translate-x-0 lg:w-[90px]' : '-translate-x-full'"
    class="sidebar fixed left-0 top-0 z-9999 flex h-screen w-[290px] flex-col overflow-y-hidden border-r border-gray-200 bg-white px-5 dark:border-gray-800 dark:bg-black lg:static lg:translate-x-0">
    <!-- SIDEBAR HEADER -->
    <div :class="sidebarToggle ? 'justify-center' : 'justify-between'"
        class="flex items-center gap-2 pt-8 sidebar-header pb-7">
        <a href="{{ route('admin.dashboard') }}">
            <span class="logo" :class="sidebarToggle ? 'hidden' : ''">
                <img class="dark:hidden" src="{{ asset('images/logo/logo.svg') }}" alt="Logo" />
                <img class="hidden dark:block" src="{{ asset('images/logo/logo-dark.svg') }}" alt="Logo" />
            </span>

            <img class="logo-icon" :class="sidebarToggle ? 'lg:block' : 'hidden'" src="{{ asset('images/logo/logo-icon.svg') }}"
                alt="Logo" />
        </a>
    </div>
    <!-- SIDEBAR HEADER -->

    <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
        <!-- Sidebar Menu -->
        <nav x-data="{ selected: $persist('{{ request()->is('admin/dashboard*') ? 'Dashboard' : '' }}') }">
            <!-- Menu Group -->
            <div>
                <h3 class="mb-4 text-xs uppercase leading-[20px] text-gray-400">
                    <span class="menu-group-title" :class="sidebarToggle ? 'lg:hidden' : ''">
                        MENU
                    </span>

                    <svg :class="sidebarToggle ? 'lg:block hidden' : 'hidden'"
                        class="mx-auto fill-current menu-group-icon" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
                            fill="" />
                    </svg>
                </h3>

                <ul class="flex flex-col gap-4 mb-6">
                    <!-- Menu Item Dashboard -->
                    <li>
                        <a href="#" @click.prevent="selected = (selected === 'Dashboard' ? '':'Dashboard')"
                            class="menu-item group"
                            :class="(selected === 'Dashboard') || isCurrentPath('admin/dashboard*') ?
                            'menu-item-active' : 'menu-item-inactive'">
                            <i class="fas fa-th-large" 
                                :class="(selected === 'Dashboard') || isCurrentPath('admin/dashboard*') ?
                                'menu-item-icon-active' : 'menu-item-icon-inactive'">
                            </i>

                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                Dashboard
                            </span>

                            <svg class="menu-item-arrow"
                                :class="[(selected === 'Dashboard') ? 'menu-item-arrow-active' : 'menu-item-arrow-inactive',
                                    sidebarToggle ? 'lg:hidden' : ''
                                ]"
                                width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.79175 7.39584L10.0001 12.6042L15.2084 7.39585" stroke=""
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>

                        <!-- Dropdown Menu Start -->
                        <div class="overflow-hidden transform translate"
                            :class="(selected === 'Dashboard') ? 'block' : 'hidden'">
                            <ul :class="sidebarToggle ? 'lg:hidden' : 'flex'"
                                class="flex flex-col gap-1 mt-2 menu-dropdown pl-9">
                                <li>
                                    <a href="{{ route('admin.dashboard') }}" class="menu-dropdown-item group"
                                        :class="isCurrentPath('admin/dashboard*') ? 'menu-dropdown-item-active' :
                                            'menu-dropdown-item-inactive'">
                                        Dashboard Home
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!-- Dropdown Menu End -->
                    </li>
                    <!-- Menu Item Dashboard -->

                    <!-- Menu Item Driver -->
                    <li>
                        <a href="#" @click.prevent="selected = (selected === 'Driver' ? '':'Driver')"
                            class="menu-item group"
                            :class="(selected === 'Driver') || isCurrentPath('admin/drivers*') ?
                            'menu-item-active' : 'menu-item-inactive'">
                            <i class="fas fa-car" 
                                :class="(selected === 'Driver') || isCurrentPath('admin/drivers*') ?
                                'menu-item-icon-active' : 'menu-item-icon-inactive'">
                            </i>

                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                Driver Management
                            </span>

                            <svg class="menu-item-arrow"
                                :class="[(selected === 'Driver') ? 'menu-item-arrow-active' : 'menu-item-arrow-inactive',
                                    sidebarToggle ? 'lg:hidden' : ''
                                ]"
                                width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.79175 7.39584L10.0001 12.6042L15.2084 7.39585" stroke=""
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>

                        <!-- Dropdown Menu Start -->
                        <div class="overflow-hidden transform translate"
                            :class="(selected === 'Driver') ? 'block' : 'hidden'">
                            <ul :class="sidebarToggle ? 'lg:hidden' : 'flex'"
                                class="flex flex-col gap-1 mt-2 menu-dropdown pl-9">
                                <li>
                                    <a href="{{ route('admin.driver.create') }}" class="menu-dropdown-item group"
                                        :class="isCurrentPath('admin/drivers/create') ? 'menu-dropdown-item-active' :
                                            'menu-dropdown-item-inactive'">
                                        Add New Driver
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.driver') }}" class="menu-dropdown-item group"
                                        :class="isCurrentPath('admin/drivers') && !isCurrentPath('admin/drivers/create') ? 'menu-dropdown-item-active' :
                                            'menu-dropdown-item-inactive'">
                                        All Drivers
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!-- Dropdown Menu End -->
                    </li>
                    <!-- Menu Item Driver -->

                    <!-- Menu Item Calendar -->
                    {{-- <li>
                        <a href="{{ route('admin.calendar') }}" @click="selected = (selected === 'Calendar' ? '':'Calendar')"
                            class="menu-item group"
                            :class="(selected === 'Calendar') && isCurrentPath('admin/calendar*') ? 'menu-item-active' :
                            'menu-item-inactive'">
                            <i class="fas fa-calendar-alt" 
                                :class="(selected === 'Calendar') && isCurrentPath('admin/calendar*') ? 'menu-item-icon-active' :
                                'menu-item-icon-inactive'">
                            </i>

                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                Calendar
                            </span>
                        </a>
                    </li> --}}
                    <!-- Menu Item Calendar -->

                    
                </ul>
            </div>

        </nav>
        <!-- Sidebar Menu -->
    </div>
</aside>