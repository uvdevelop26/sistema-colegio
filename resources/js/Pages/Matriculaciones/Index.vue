<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue';
import Welcome from '@/Components/Welcome.vue';
import TextInput from '@/Components/TextInput.vue';
import Icon from '@/Components/Icon.vue';
import GradientLink from '@/Components/GradientLink.vue';

const props = defineProps({
    matriculaciones: {
        type: Array,
        default: () => [],
    },
});

const existeMatriculaciones = computed(() => props.matriculaciones.length > 0);

//estilos para el badge de estado
const estadoStyle = {
    pendiente: 'bg-red-600',
    parcial: 'bg-blue-600',
    pagado: 'bg-emerald-600',
};

const defaultEstadoStyle = 'bg-slate-100';

const estadoBadgeClass = (estadoName) => {
    if (!estadoName) return defaultEstadoStyle;
    const key = estadoName.toLowerCase().trim();
    return estadoStyle[key] ?? defaultEstadoStyle;
};


</script>

<template>
    <AppLayout title="Matriculaciones">
        <template #header>
            <h2 class="font-semibold text-white text-lg leading-tight">
                <Link :href="route('matriculaciones.index')" class="hover:text-rose-200">Matriculaciones </Link>
            </h2>
        </template>


        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 h-full w-full">
            <div class="flex items-center justify-between mb-6">
                <TextInput id="search" type="password" class="mr-3 block w-full max-w-md" placeholder="Buscar roles..."
                    autocomplete="search" />
                <GradientLink href="/matriculaciones/create">
                    <icon name="plus" class="relative z-10 block w-2 h-2 fill-white" />
                    <span class="relative z-10 hidden text-xs font-semibold sm:inline">&nbsp;Agregar</span>
                </GradientLink>
            </div>
            <!-- tabla -->
            <div class="overflow-hidden sm:rounded-lg">
                <div class="max-w-7xl">
                    <div class="w-full overflow-x-auto rounded-md">
                        <div v-if="!existeMatriculaciones" class="text-center py-4">
                            <p class="text-gray-500">No hay matriculaciones registradas.</p>
                        </div>
                        <template v-else>
                            <table
                                class="w-full whitespace-nowrap border-separate border-spacing-y-2 text-sm rounded-md shadow-md">
                                <tbody>
                                    <tr v-for="(matriculacione, index) in matriculaciones" :key="matriculacione.id"
                                        class="hover:bg-gray-200 transition-colors shadow group">
                                        <td class="border-t max-w-7 bg-white rounded-l-xl group-hover:bg-gray-100">
                                            <Link :href="route('matriculaciones.show', matriculacione.id)"
                                                class="flex items-center px-6 py-4 focus:text-indigo-500">
                                                {{ index + 1 }}
                                            </Link>
                                        </td>
                                        <td class="border-t bg-white group-hover:bg-gray-100">
                                            <Link :href="route('matriculaciones.show', matriculacione.id)"
                                                class="px-6 py-4 flex flex-col font-medium focus:text-indigo-500">
                                                Año Lectivo
                                                <div class="text-sm font-normal text-gray-600">
                                                    {{ matriculacione.anio_lectivo }}
                                                </div>
                                            </Link>
                                        </td>
                                        <td class="border-t bg-white group-hover:bg-gray-100">
                                            <Link :href="route('matriculaciones.show', matriculacione.id)"
                                                class="flex items-center px-6 py-4 focus:text-indigo-500">
                                                {{ matriculacione.alumno.persona.nombre }}
                                                {{ matriculacione.alumno.persona.apellido }}
                                            </Link>
                                        </td>
                                        <td class="border-t bg-white group-hover:bg-gray-100">
                                            <Link :href="route('matriculaciones.show', matriculacione.id)"
                                                class="flex items-center px-6 py-4 focus:text-indigo-500" tabindex="-1">
                                                <span class="inline-block w-3 h-3 rounded-full shadow shrink-0"
                                                    :class="estadoBadgeClass(matriculacione.estado_pago)"></span>
                                                <span class="ml-2 text-sm text-gray-600">{{ matriculacione.estado_pago }}</span>
                                            </Link>
                                        </td>
                                        <td class="w-px border-t bg-white rounded-r-xl group-hover:bg-gray-100">
                                            <Link :href="route('matriculaciones.show', matriculacione.id)"
                                                class="flex items-center px-4 group" tabindex="-1">
                                                <icon name="cheveron-right"
                                                    class="block w-6 h-6 fill-gray-400 group-focus:fill-indigo-600" />
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
