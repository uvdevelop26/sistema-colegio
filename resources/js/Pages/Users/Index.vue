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
import TableContainer from '@/Components/TableContainer.vue';
import SearchInput from '@/Components/SearchInput.vue';

const props = defineProps({
    users: {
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
});

const mostrarSugerencias = ref(false);

const opcionesBusqueda = computed(() =>
    props.users.map((user) => ({
        id: user.id,
        nombreCompleto: `${user.persona?.nombre ?? ''} ${user.persona?.apellido ?? ''}`.trim(),
        username: user.username ?? '',
        documento: user.persona?.numero_documento ?? '',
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
    <AppLayout title="Usuarios">
        <template #header>
            <h2 class="font-semibold text-white text-lg leading-tight">
                <Link :href="route('users.index')" class="hover:text-rose-200">Usuarios </Link>
            </h2>
        </template>


        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
            <!-- buscar y agregar barra -->
            <div class="mb-3 md:flex md:items-center md:gap-3">
                <div class="flex flex-col gap-1 md:flex-row md:w-full">
                    <div class="relative md:flex-1">
                        <label for="search_user" class="text-gray-600 text-sm relative block">
                            <icon name="search"
                                class="absolute left-2.5 top-1/2 -translate-y-1/2 z-10 w-4 h-4 fill-sky-700" />
                            <input id="search_user" v-model="form.search" type="text" name="search_user"
                                autocomplete="off" placeholder="Buscar por usuario o nombre..."
                                @focus="mostrarSugerencias = true" @input="mostrarSugerencias = true"
                                @keydown.enter.prevent="ejecutarBusqueda" @keydown.esc="mostrarSugerencias = false"
                                class="border-gray-300 w-full pl-8 pr-4 py-2 focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic" />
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
                    <div class="relative md:flex-1">
                        <label for="search_user" class="text-gray-600 text-sm relative block">
                            <icon name="search"
                                class="absolute left-2.5 top-1/2 -translate-y-1/2 z-10 w-4 h-4 fill-sky-700" />
                            <input id="search_user" type="text" name="search_user" autocomplete="off"
                                placeholder="filtrar por rol del usuario"
                                class="border-gray-300 w-full pl-8 pr-4 py-2 focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic" />
                        </label>
                    </div>
                </div>
                <!-- buscar y agregar -->
                <div class="text-end md:shrink-0">
                    <PrimaryButton type="button" class="shrink-0 mr-1" @click="ejecutarBusqueda">
                        <span class="relative z-10 text-xs font-semibold">&nbsp;Buscar</span>
                    </PrimaryButton>
                    <GradientLink href="/users/create" class="shrink-0 mt-1 ml-auto md:mt-0">
                        <icon name="plus" class="relative z-10 block w-2 h-2 fill-white" />
                        <span class="relative z-10 text-xs font-semibold">&nbsp;Agregar</span>
                    </GradientLink>
                </div>
            </div>
            <!-- tabla -->
            <div class="overflow-hidden sm:rounded-lg">
                <div class="w-full overflow-x-auto rounded-md">
                    <table
                        class="w-full whitespace-nowrap border-separate border-spacing-y-2 text-sm rounded-md shadow-md">
                        <tbody>
                            <tr v-for="(user, index) in users" class="hover:bg-gray-200 transition-colors shadow group">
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
            </div class="overflow-hidden sm:rounded-lg">
        </div>
    </AppLayout>
</template>
