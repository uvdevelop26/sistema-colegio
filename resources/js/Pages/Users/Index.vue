<script setup>
import { Link } from '@inertiajs/vue3';
import { reactive, computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { pickBy } from 'lodash-es';
import AppLayout from '@/Layouts/AppLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import GradientLink from '@/Components/GradientLink.vue';
import Icon from '@/Components/Icon.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TableContainer from '@/Components/TableContainer.vue';
import SearchInput from '@/Components/SearchInput.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
    users: {
        type: Array,
        default: () => [],
    },
    roles: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

//busqueda de usuarios
const form = reactive({
    search: props.filters.search ?? '',
    role: props.filters.role ?? '',
    page: 1
});

const mostrarSugerencias = ref(false);

const opcionesBusqueda = computed(() =>
    props.users.data.map((user) => ({
        id: user.id,
        nombreCompleto: `${user.persona?.nombre ?? ''} ${user.persona?.apellido ?? ''}`.trim(),
        username: user.username ?? '',
        documento: user.persona?.numero_documento ?? '',
        role: user.roles[0]?.nombre ?? ''
    }))
);

const sugerencias = computed(() => {
    const termino = form.search.trim().toLowerCase();

    if (!termino || !mostrarSugerencias.value) {
        return [];
    }

    return opcionesBusqueda.value
        .filter((item) =>
            item.username.toLowerCase().includes(termino) ||
            item.nombreCompleto.toLowerCase().includes(termino) ||
            item.documento.toLowerCase().includes(termino)
        )
        .slice(0, 6); // Limita a 6 sugerencias para no saturar la UI
});

const seleccionarSugerencia = (item) => {
    form.search = item.username || item.nombreCompleto;
    mostrarSugerencias.value = false;
};

const ejecutarBusqueda = () => {
    mostrarSugerencias.value = false;

    router.get(
        route('users.index'),
        {
            search: form.search.trim() || undefined,
            role: form.role || undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            only: ['users', 'filters'],
        }
    );
};

const mostrarTodo = () => {
    form.search = "";
    form.role = "";
    form.page = 1;
    ejecutarBusqueda();
};


//estilos para el badge de estado
const estadoStyle = {
    inactivo: 'bg-red-600',
    suspendido: 'bg-blue-600',
    activo: 'bg-emerald-600',
};

const defaultEstadoStyle = 'bg-slate-100';

const estadoBadgeClass = (estadoName) => {
    if (!estadoName) return defaultEstadoStyle;
    const key = estadoName.toLowerCase().trim();
    return estadoStyle[key] ?? defaultEstadoStyle;
};

</script>

<template>
    <AppLayout title="Usuarios">
        <template #header>
            <h2 class="font-semibold text-white text-lg leading-tight">
                <Link :href="route('users.index')" class="hover:text-rose-200">Usuarios </Link>
            </h2>
        </template>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
            <!-- buscar y agregar barra -->
            <div class="mb-3 md:flex md:items-center md:gap-3">
                <div class="flex flex-col gap-1 md:flex-row md:w-full md:items-center">
                    <!-- ícono search -->
                    <div
                        class="h-9 w-9 flex items-center justify-center rounded-full shadow-md shrink-0 bg-escuela-gradiente">
                        <icon name="search" class="z-10 w-4 h-4 fill-white" />
                    </div>
                    <!-- filtrar por nombre de usuario -->
                    <div class="relative md:flex-1">
                        <label for="search_user" class="text-gray-600 text-sm relative block">
                            <input id="search_user" v-model="form.search" type="text" name="search_user"
                                autocomplete="off" placeholder="Buscar por usuario o nombre..."
                                @focus="mostrarSugerencias = true" @input="mostrarSugerencias = true"
                                @keydown.enter.prevent="ejecutarBusqueda" @keydown.esc="mostrarSugerencias = false"
                                class="border-gray-300 w-full px-4 py-2 focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic" />
                        </label>
                        <ul v-if="sugerencias.length > 0"
                            class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-md shadow-lg max-h-60 overflow-y-auto divide-y divide-gray-100">
                            <li v-for="item in sugerencias" :key="item.id"
                                @mousedown.prevent="seleccionarSugerencia(item)"
                                class="px-3 py-2 cursor-pointer hover:bg-sky-50 flex items-center justify-between text-sm">
                                <div>
                                    <p class="font-medium text-gray-800">{{ item.nombreCompleto || 'Sin nombre' }}</p>
                                    <p class="text-xs text-gray-500">@{{ item.username }}</p>
                                </div>
                                <span class="text-xs text-sky-600 font-medium">Seleccionar</span>
                            </li>
                        </ul>
                    </div>
                    <!-- filtrar por rol -->
                    <div class="relative md:flex-1">
                        <select-input class="relative md:flex-1" v-model="form.role" id="search_role">
                            <option :value="null" selected>-- Todos los roles --</option>
                            <option v-for="role in roles" :key="role.id" :value="role.nombre">
                                {{ role.nombre }}
                            </option>
                        </select-input>
                    </div>
                </div>
                <!-- buscar y limpiar -->
                <div class="text-end md:shrink-0 mt-1 lg:mt-0">
                    <PrimaryButton type="button" class="shrink-0 mr-1" @click="ejecutarBusqueda">
                        <span class="relative z-10 text-xs font-semibold">&nbsp;Buscar</span>
                    </PrimaryButton>
                    <button type="button" @click="mostrarTodo"
                        class="inline-flex px-4 py-2 bg-gray-700 font-semibold text-xs text-white items-center rounded-2xl hover:bg-gray-600 focus:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150 active:bg-gray-900 focus:ring-gray-500">
                        Ver todo
                    </button>
                </div>
            </div>
            <!-- tabla -->
            <div class="overflow-hidden">
                <div
                    class="h-11 px-6 bg-white border-l border-gray-500 shadow flex items-center justify-between lg:px-8">
                    <span class="text-xs text-gray-600 text-wrap">Lista de Usuarios - Sistema Colegio NSH</span>
                    <div class="flex h-full items-center">
                        <!-- botón descargar -->
                        <button type="button"
                            class="h-8 w-8 mr-2 rounded-full shrink-0 shadow-md overflow-hidden inline-flex items-center justify-center bg-white hover:bg-gray-100 border border-gray-700 focus:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150">
                            <Icon name="descarga" class="relative z-10 block w-4 h-auto fill-gray-700" />
                        </button>
                        <!-- link agregar -->
                        <Link href="/users/create"
                            class="h-8 w-8 rounded-full shrink-0 shadow-md overflow-hidden inline-flex items-center justify-center bg-white hover:bg-gray-100 border border-gray-700 focus:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150">
                            <icon name="plus" class="relative z-10 block w-3 h-auto fill-gray-700" />
                        </Link>
                    </div>
                </div>
                <div class="w-full overflow-x-auto rounded-md">
                    <table
                        class="w-full whitespace-nowrap border-separate border-spacing-y-2 text-sm rounded-md shadow-md">
                        <tbody>
                            <tr v-for="(user, index) in users.data" class="hover:bg-gray-200 transition-colors shadow group">
                                <td class="border-t max-w-7 bg-white rounded-l-xl group-hover:bg-gray-100">
                                    <Link :href="route('users.show', user.slug)"
                                        class="px-6 py-4 flex items-center focus:text-indigo-500">
                                        {{ index + 1 }}
                                    </Link>
                                </td>
                                <td class="border-t bg-white group-hover:bg-gray-100">
                                    <Link :href="route('users.show', user.slug)"
                                        class="px-6 py-4 flex flex-col font-medium focus:text-indigo-500">
                                        {{ user.persona.nombre }} {{ user.persona.apellido }}
                                        <div class="text-xs font-normal text-gray-600">nombre de usuario: {{
                                            user.username }}
                                        </div>
                                    </Link>
                                </td>
                                <td class="border-t bg-white group-hover:bg-gray-100">
                                    <Link :href="route('users.show', user.slug)"
                                        class="flex items-center px-6 py-4 focus:text-indigo-500" tabindex="-1">
                                        <span
                                            class="px-2.5 py-0.5 inline-flex items-center rounded-full text-sm shadow text-gray-600 border border-gray-300  bg-gray-200 font-medium capitalize">
                                            {{ user.roles?.[0]?.nombre }}
                                        </span>
                                    </Link>
                                </td>
                                <td class="border-t bg-white group-hover:bg-gray-100">
                                    <Link :href="route('users.show', user.slug)"
                                        class="flex items-center px-6 py-4 focus:text-indigo-500" tabindex="-1">
                                        <span class="inline-block w-3 h-3 rounded-full shadow shrink-0"
                                            :class="estadoBadgeClass(user.estado)"></span>
                                        <span class="ml-2 text-sm text-gray-600">{{ user.estado }}</span>
                                    </Link>
                                </td>
                                <td class="w-px border-t bg-white group-hover:bg-gray-100 rounded-r-xl">
                                    <Link :href="route('users.show', user.slug)" class="flex items-center px-4 group"
                                        tabindex="-1">
                                        <icon name="cheveron-right"
                                            class="block w-6 h-6 fill-gray-400 group-focus:fill-indigo-600" />
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <pagination class="mt-2" :links="users.links" @change-page="page => form.page = page" />
            </div>
        </div>
    </AppLayout>
</template>
