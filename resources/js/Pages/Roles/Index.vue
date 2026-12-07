<script setup>
import { Link } from '@inertiajs/vue3';
import { reactive, ref, computed } from 'vue'
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Welcome from '@/Components/Welcome.vue';
import Icon from '@/Components/Icon.vue';
import GradientLink from '@/Components/GradientLink.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    roles: {
        type: Array,
        default: () => []
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

//busqueda de usuarios
const form = reactive({
    search: props.filters.search ?? '',
});

const mostrarSugerencias = ref(false);

const opcionesBusqueda = computed(() =>
    props.roles.map((role) => ({
        id: role.id,
        nombre: role.nombre ?? '',
        estado: role.estado ?? '',
    }))
);

const sugerencias = computed(() => {
    const termino = form.search.trim().toLowerCase();

    if (!termino || !mostrarSugerencias.value) {
        return [];
    }

    return opcionesBusqueda.value
        .filter((item) =>
            item.nombre.toLowerCase().includes(termino) ||
            item.estado.toLowerCase().includes(termino)
        )
        .slice(0, 6);
});

const seleccionarSugerencia = (item) => {
    form.search = item.nombre || item.estado;
    mostrarSugerencias.value = false;
};

const ejecutarBusqueda = () => {
    mostrarSugerencias.value = false;

    router.get(
        route('roles.index'),
        { search: form.search.trim() || undefined },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    );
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
    <AppLayout title="Roles">
        <template #header>
            <h2 class="font-semibold text-white text-lg leading-tight">
                <Link :href="route('roles.index')" class="hover:text-rose-200">Roles </Link>
            </h2>
        </template>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
            <div class="mb-5 flex flex-wrap items-center md:flex-nowrap">
                <div class="relative mr-3 block w-full max-w-2xl">
                    <label for="search_role" class="text-gray-600 text-sm relative block">
                        <!-- ícono buscar -->
                        <icon name="search"
                            class="absolute left-2.5 top-1/2 -translate-y-1/2 z-10 w-4 h-4 fill-sky-700" />
                        <!-- input -->
                        <input id="search_role" v-model="form.search" type="text" name="search_role" autocomplete="off"
                            placeholder="Buscar por nombre o estado..." @focus="mostrarSugerencias = true"
                            @input="mostrarSugerencias = true" @keydown.enter.prevent="ejecutarBusqueda"
                            @keydown.esc="mostrarSugerencias = false"
                            class="border-gray-300 w-full pl-8 pr-4 py-2 focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic" />
                        <!-- botón buscar -->
                        <!-- <button type="button" class="absolute right-2.5 top-1/2 -translate-y-1/2 cursor-pointer">                      
                            </button> -->
                    </label>
                    <ul v-if="sugerencias.length > 0"
                        class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-md shadow-lg max-h-60 overflow-y-auto divide-y divide-gray-100">
                        <li v-for="item in sugerencias" :key="item.id" @mousedown.prevent="seleccionarSugerencia(item)"
                            class="px-3 py-2 cursor-pointer hover:bg-sky-50 flex items-center justify-between text-sm">
                            <div>
                                <p class="font-medium text-gray-800">{{ item.nombre || 'Sin nombre' }}</p>
                                <p class="text-xs text-gray-500">{{ item.estado }}</p>
                            </div>
                            <span class="text-xs text-sky-600 font-medium">Seleccionar</span>
                        </li>
                    </ul>
                </div>
                <!-- buscar -->
                <PrimaryButton type="button" class="shrink-0 mt-1 md:mt-0" @click="ejecutarBusqueda">
                    <span class="relative z-10 text-xs font-semibold">&nbsp;Buscar</span>
                </PrimaryButton>
                <!-- agregar nuevo -->
                <GradientLink href="/roles/create" class="shrink-0 mt-1 ml-auto md:mt-0">
                    <icon name="plus" class="relative z-10 block w-2 h-2 fill-white" />
                    <span class="relative z-10 text-xs font-semibold">&nbsp;Agregar</span>
                </GradientLink>
            </div>
            <!-- tabla -->
            <div class="overflow-hidden sm:rounded-lg">
                <div class="max-w-7xl">
                    <div class="w-full overflow-x-auto rounded-md">
                        <table
                            class="w-full whitespace-nowrap border-separate border-spacing-y-2 text-sm rounded-md shadow-md">
                            <tbody>
                                <tr v-for="(role, index) in roles"
                                    class="hover:bg-gray-200 transition-colors shadow group">
                                    <td class="border-t max-w-7 bg-white rounded-l-xl group-hover:bg-gray-100">
                                        <Link :href="route('roles.show', role.slug)"
                                            class="flex items-center px-6 py-4 focus:text-indigo-500">
                                            {{ index + 1 }}
                                        </Link>
                                    </td>
                                    <td class="border-t bg-white group-hover:bg-gray-100">
                                        <Link :href="route('roles.show', role.slug)"
                                            class="px-6 py-4 flex flex-col font-medium capitalize focus:text-indigo-500">
                                            {{ role.nombre }}
                                        </Link>
                                    </td>
                                    <td class="border-t bg-white group-hover:bg-gray-100">
                                        <Link :href="route('roles.show', role.slug)"
                                            class="flex items-center px-6 py-4 focus:text-indigo-500" tabindex="-1">
                                            <span class="inline-block w-3 h-3 rounded-full shadow shrink-0"
                                                :class="estadoBadgeClass(role.estado)"></span>
                                            <span class="ml-2 text-sm text-gray-600">{{ role.estado }}</span>
                                        </Link>
                                    </td>
                                    <td class="w-px border-t bg-white rounded-r-xl group-hover:bg-gray-100">
                                        <Link :href="route('roles.show', role.slug)"
                                            class="flex items-center px-4 group" tabindex="-1">
                                            <icon name="cheveron-right"
                                                class="block w-6 h-6 fill-gray-400 group-focus:fill-indigo-600" />
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
