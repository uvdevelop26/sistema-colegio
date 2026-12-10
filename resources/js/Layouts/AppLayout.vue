<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import ApplicationMark from '@/Components/ApplicationMark.vue';
import Banner from '@/Components/Banner.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import Icon from '@/Components/Icon.vue';
import LogoColegio from '@/Components/LogoColegio.vue';

defineProps({
    title: String,
});

const showingNavigationDropdown = ref(false);

const switchToTeam = (team) => {
    router.put(route('current-team.update'), {
        team_id: team.id,
    }, {
        preserveState: false,
    });
};

const logout = () => {
    router.post(route('logout'));
};

const getInitialSubmenus = () => {
    const activeMenus = [];
    if (route().current('users.*')) activeMenus.push('users');
    if (route().current('roles.*')) activeMenus.push('roles');
    if (route().current('instituciones.*')) activeMenus.push('instituciones');
    if (route().current('niveles.*')) activeMenus.push('niveles');
    if (route().current('curso_grados.*')) activeMenus.push('curso_grados');
    if (route().current('matriculaciones.*')) activeMenus.push('matriculaciones');
    return activeMenus;
};

const openSubmenus = ref(getInitialSubmenus());

const toggleSubmenu = (menuName) => {
    const index = openSubmenus.value.indexOf(menuName);
    if (index > -1) {
        // Si ya está abierto, se elimina del array
        openSubmenus.value.splice(index, 1);
    } else {
        // Si no está, lo agregamos 
        openSubmenus.value.push(menuName);
    }
};

</script>

<template>
    <div>

        <Head :title="title" />

        <Banner />

        <div class="min-h-screen md:flex overflow-hidden">
            <!-- barra de navegación -->
            <nav class="w-full bg-white border border-b shadow-md md:border-r md:w-56 md:h-screen md:shrink-0">
                <!-- movile designe logo y hamburguer -->
                <div class="w-full px-4 sm:px-6 lg:px-3">
                    <div class="h-16 flex justify-between">
                        <!-- Logo -->
                        <div class="flex">
                            <div class="shrink-0 flex items-center">
                                <Link :href="route('dashboard')">
                                    <LogoColegio class="block h-9 w-auto" />
                                </Link>
                            </div>
                        </div>
                        <!-- Hamburger -->
                        <div class="-me-2 flex items-center md:hidden">
                            <button
                                class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out"
                                @click="showingNavigationDropdown = !showingNavigationDropdown">
                                <svg class="size-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path
                                        :class="{ 'hidden': showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16" />
                                    <path
                                        :class="{ 'hidden': !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Responsive Navigation Menu -->
                <div :class="{ 'block': showingNavigationDropdown, 'hidden': !showingNavigationDropdown }"
                    class="md:hidden">
                    <div class="pt-2 pb-3 space-y-1">
                        <ResponsiveNavLink :href="route('dashboard')" :active="route().current('dashboard')">
                            Dashboard
                        </ResponsiveNavLink>
                    </div>
                    <!-- Responsive Settings Options -->
                    <div class="pt-4 pb-1 border-t border-gray-200">
                        <div class="flex items-center px-4">
                            <div v-if="$page.props.jetstream.managesProfilePhotos" class="shrink-0 me-3">
                                <img class="size-10 rounded-full object-cover"
                                    :src="$page.props.auth.user.profile_photo_url" :alt="$page.props.auth.user.name">
                            </div>
                            <div>
                                <div class="font-medium text-base text-gray-800">
                                    {{ $page.props.auth.user.name }}
                                </div>
                                <div class="font-medium text-sm text-gray-500">
                                    {{ $page.props.auth.user.email }}
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('profile.show')" :active="route().current('profile.show')">
                                Profile
                            </ResponsiveNavLink>

                            <ResponsiveNavLink v-if="$page.props.jetstream.hasApiFeatures"
                                :href="route('api-tokens.index')" :active="route().current('api-tokens.index')">
                                API Tokens
                            </ResponsiveNavLink>

                            <!-- Authentication -->
                            <form method="POST" @submit.prevent="logout">
                                <ResponsiveNavLink as="button">
                                    Log Out
                                </ResponsiveNavLink>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- desktop sidebar -->
                <div class="hidden md:block md:h-full md:w-full md:pb-20">
                    <ul class="flex flex-col px-3 h-full overflow-y-auto">
                        <!-- dashboard -->
                        <li>
                            <NavLink :href="route('dashboard')" :active="route().current('dashboard')" class="group">
                                <Icon class="w-3 h-auto mr-3 group-hover:fill-white group-focus:fill-white"
                                    name="dashboard"
                                    :class="route().current('dashboard') ? 'fill-white' : 'fill-gray-400'" />
                                Dashboard
                            </NavLink>
                        </li>
                        <li class="py-1 mt-1 text-xs text-gray-600">CONFIG USUARIOS</li>
                        <!-- usuarios -->
                        <li class="mb-1">
                            <button
                                class="w-full inline-flex px-2 py-2 text-sm items-center justify-between rounded-2xl leading-5 group hover:bg-sky-600 group"
                                @click="toggleSubmenu('users')">
                                <div class="flex items-center font-medium group-hover:text-white">
                                    <Icon name="user" class="w-3 h-auto mr-3 fill-gray-400 group-hover:fill-white" />
                                    Usuarios
                                </div>
                                <Icon name="cheveron-right" class="h-3 w-3 fill-gray-600 group-hover:fill-white"
                                    :class="{ 'rotate-90': openSubmenus.includes('users') }" />
                            </button>
                            <ul v-show="openSubmenus.includes('users')"
                                class="ml-3 mb-2 pl-1 border-l border-gray-400 flex flex-col gap-1">
                                <li>
                                    <NavLink :href="route('users.index')" :active="route().current('users.index')">
                                        Lista
                                    </NavLink>
                                </li>
                                <li>
                                    <NavLink :href="route('users.create')" :active="route().current('users.create')">
                                        Crear
                                    </NavLink>
                                </li>
                            </ul>
                        </li>
                        <!-- botón roles -->
                        <li>
                            <button
                                class="w-full inline-flex px-2 py-2 text-sm items-center justify-between rounded-2xl leading-5 group hover:bg-sky-600 group"
                                @click="toggleSubmenu('roles')">
                                <div class="flex items-center font-medium group-hover:text-white">
                                    <Icon class="w-4 h-auto mr-3 fill-gray-400 group-hover:fill-white"
                                        name="etiqueta" />
                                    Roles
                                </div>
                                <Icon name="cheveron-right" class="h-3 w-3 fill-gray-600 group-hover:fill-white"
                                    :class="{ 'rotate-90': openSubmenus.includes('roles') }" />
                            </button>
                            <ul v-show="openSubmenus.includes('roles')"
                                class="ml-3 mb-2 pl-1 border-l border-gray-400 flex flex-col gap-1">
                                <li>
                                    <NavLink :href="route('roles.index')" :active="route().current('roles.index')">
                                        Lista
                                    </NavLink>
                                </li>
                                <li>
                                    <NavLink :href="route('roles.create')" :active="route().current('roles.create')">
                                        Crear
                                    </NavLink>
                                </li>
                            </ul>
                        </li>
                        <li class="py-1 mt-1 text-xs text-gray-600">INSTITUCIONES</li>
                        <!--  instituciones -->
                        <li>
                            <button
                                class="w-full inline-flex px-2 py-2 text-sm items-center justify-between rounded-2xl leading-5 group hover:bg-sky-600 group"
                                @click="toggleSubmenu('instituciones')">
                                <div class="flex items-center font-medium group-hover:text-white">
                                    <Icon class="w-4 h-auto mr-3 fill-gray-400 group-hover:fill-white" name="sede" />
                                    Instituciones
                                </div>
                                <Icon name="cheveron-right" class="h-3 w-3 fill-gray-600 group-hover:fill-white"
                                    :class="{ 'rotate-90': openSubmenus.includes('instituciones') }" />
                            </button>
                            <ul v-show="openSubmenus.includes('instituciones')"
                                class="ml-3 mb-2 pl-1 border-l border-gray-400 flex flex-col gap-1">
                                <li>
                                    <NavLink :href="route('instituciones.index')"
                                        :active="route().current('instituciones.index')">
                                        Lista
                                    </NavLink>
                                </li>
                                <li>
                                    <NavLink :href="route('instituciones.create')"
                                        :active="route().current('instituciones.create')">
                                        Crear
                                    </NavLink>
                                </li>
                            </ul>
                        </li>
                        <!-- actividades -->
                        <li>
                            <NavLink :href="route('actividades.index')" :active="route().current('actividades.index')"
                                class="group">
                                <Icon class="w-4 h-auto mr-3 group-hover:fill-white group-focus:fill-white"
                                    name="actividad"
                                    :class="route().current('actividades.index') ? 'fill-white' : 'fill-gray-400'" />
                                Actividades
                            </NavLink>
                        </li>
                        <li class="py-1 mt-1 text-xs text-gray-600">ACADÉMICOS</li>
                        <!--  niveles -->
                        <li>
                            <button
                                class="w-full inline-flex px-2 py-2 text-sm items-center justify-between rounded-2xl leading-5 group hover:bg-sky-600 group"
                                @click="toggleSubmenu('niveles')">
                                <div class="flex items-center font-medium group-hover:text-white">
                                    <Icon class="w-4 h-auto mr-3 fill-gray-400 group-hover:fill-white" name="bookmark" />
                                    Niveles
                                </div>
                                <Icon name="cheveron-right" class="h-3 w-3 fill-gray-600 group-hover:fill-white"
                                    :class="{ 'rotate-90': openSubmenus.includes('niveles') }" />
                            </button>
                            <ul v-show="openSubmenus.includes('niveles')"
                                class="ml-3 mb-2 pl-1 border-l border-gray-400 flex flex-col gap-1">
                                <li>
                                    <NavLink :href="route('niveles.index')" :active="route().current('niveles.index')">
                                        Lista
                                    </NavLink>
                                </li>
                                <li>
                                    <NavLink :href="route('niveles.create')"
                                        :active="route().current('niveles.create')">
                                        Crear
                                    </NavLink>
                                </li>
                            </ul>
                        </li>
                        <!--  cursos - grados -->
                        <li>
                            <button
                                class="w-full inline-flex px-2 py-2 text-sm items-center justify-between rounded-2xl leading-5 group hover:bg-sky-600 group"
                                @click="toggleSubmenu('curso_grados')">
                                <div class="flex items-center font-medium group-hover:text-white">
                                    <Icon class="w-4 h-auto mr-3 fill-gray-400 group-hover:fill-white" name="academico" />
                                    Cursos - Grados
                                </div>
                                <Icon name="cheveron-right" class="h-3 w-3 fill-gray-600 group-hover:fill-white"
                                    :class="{ 'rotate-90': openSubmenus.includes('curso_grados') }" />
                            </button>
                            <ul v-show="openSubmenus.includes('curso_grados')"
                                class="ml-3 mb-2 pl-1 border-l border-gray-400 flex flex-col gap-1">
                                <li>
                                    <NavLink :href="route('curso_grados.index')"
                                        :active="route().current('curso_grados.index')">
                                        Lista
                                    </NavLink>
                                </li>
                                <li>
                                    <NavLink :href="route('curso_grados.create')"
                                        :active="route().current('curso_grados.create')">
                                        Crear
                                    </NavLink>
                                </li>
                            </ul>
                        </li>
                        <!-- matriculaciones -->
                        <li>
                            <button
                                class="w-full inline-flex px-2 py-2 rounded-2xl text-sm leading-5 items-center justify-between group hover:bg-sky-600 group"
                                @click="toggleSubmenu('matriculaciones')">
                                <div class="flex items-center font-medium group-hover:text-white">
                                    <Icon class="w-4 h-auto mr-3 fill-gray-400 group-hover:fill-white" name="matriculaciones" />
                                    Matriculaciones
                                </div>
                                <Icon name="cheveron-right" class="h-3 w-3 fill-gray-600 group-hover:fill-white"
                                    :class="{ 'rotate-90': openSubmenus.includes('matriculaciones') }" />
                            </button>
                            <ul v-show="openSubmenus.includes('matriculaciones')"
                                class="ml-3 mb-2 pl-1 border-l border-gray-400 flex flex-col gap-1">
                                <li>
                                    <NavLink :href="route('matriculaciones.index')"
                                        :active="route().current('matriculaciones.index')">
                                        Lista
                                    </NavLink>
                                </li>
                                <li>
                                    <NavLink :href="route('matriculaciones.create')"
                                        :active="route().current('matriculaciones.create')">
                                        Crear
                                    </NavLink>
                                </li>
                            </ul>
                        </li>
                        <!-- acciones -->
                        <li class="py-1 mt-1 text-xs text-gray-600">ACCIONES</li>
                        <li>
                            <NavLink :href="route('asistencias.index')" :active="route().current('asistencias.index')" class="group">
                                <Icon class="w-4 h-auto mr-3 group-hover:fill-white group-focus:fill-white"
                                    name="abrir_caja"
                                    :class="route().current('asistencias.abrir') ? 'fill-white' : 'fill-gray-400'" />
                                Asistencias
                            </NavLink>
                        </li>
                        <!-- transacciones -->
                        <li class="py-1 mt-1 text-xs text-gray-600">TRANSACCIONES</li>
                        <!-- abrir caja -->
                        <li>
                            <NavLink :href="route('cajas.abrir')" :active="route().current('cajas.abrir')" class="group">
                                <Icon class="w-4 h-auto mr-3 group-hover:fill-white group-focus:fill-white"
                                    name="abrir_caja"
                                    :class="route().current('cajas.abrir') ? 'fill-white' : 'fill-gray-400'" />
                                Abrir Caja
                            </NavLink>
                        </li>
                        <!-- cerrar caja -->
                        <li>
                            <NavLink :href="route('cajas.cerrar')" :active="route().current('cajas.cerrar')" class="group">
                                <Icon class="w-4 h-auto mr-3 group-hover:fill-white group-focus:fill-white"
                                    name="cerrar_caja"
                                    :class="route().current('cajas.cerrar') ? 'fill-white' : 'fill-gray-400'" />
                                Cerrar Caja
                            </NavLink>
                        </li>
                    </ul>
                </div>
            </nav>
            <div class="flex-1 min-w-0 h-screen flex flex-col">
                <!-- Page Heading -->
                <header v-if="$slots.header"
                    class="h-16 px-4 bg-escuela-gradiente shadow border-b flex justify-between md:px-6 lg:px-8 md:w-full">
                    <!-- header -->
                    <div class="h-full w-full flex items-center">
                        <slot name="header" />
                    </div>
                    <!-- log out dropdown -->
                    <div class="hidden md:flex md:items-center md:ms-6">
                        <!-- Settings Dropdown -->
                        <div class="ms-3 relative">
                            <Dropdown align="right" width="48">
                                <template #trigger>
                                    <button v-if="$page.props.jetstream.managesProfilePhotos"
                                        class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                        <img class="size-8 rounded-full object-cover"
                                            :src="$page.props.auth.user.profile_photo_url"
                                            :alt="$page.props.auth.user.username">
                                    </button>
                                    <span v-else class="inline-flex rounded-md">
                                        <button type="button"
                                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                            {{ $page.props.auth.user.username }}
                                            <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                            </svg>
                                        </button>
                                    </span>
                                </template>
                                <template #content>
                                    <!-- Account Management -->
                                    <div class="block px-4 py-2 text-xs text-gray-400">
                                        Manage Account
                                    </div>

                                    <DropdownLink :href="route('profile.show')">
                                        Profile
                                    </DropdownLink>

                                    <DropdownLink v-if="$page.props.jetstream.hasApiFeatures"
                                        :href="route('api-tokens.index')">
                                        API Tokens
                                    </DropdownLink>

                                    <div class="border-t border-gray-200" />

                                    <!-- Authentication -->
                                    <form @submit.prevent="logout">
                                        <DropdownLink as="button">
                                            Log Out
                                        </DropdownLink>
                                    </form>
                                </template>
                            </Dropdown>
                        </div>
                    </div>
                </header>
                <!-- Page Content -->
                <main class="w-full h-full pt-12 pb-5 overflow-y-auto bg-gray-200">
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>
