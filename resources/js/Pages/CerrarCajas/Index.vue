<script setup>
import { Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { formatDateTimeSplit } from '@/Utils/Helpers';
import AppLayout from '@/Layouts/AppLayout.vue';
import Welcome from '@/Components/Welcome.vue';
import TextInput from '@/Components/TextInput.vue';
import Icon from '@/Components/Icon.vue';
import GradientLink from '@/Components/GradientLink.vue';

const props = defineProps({
    cajasAbiertas: {
        type: Array,
        default: () => []
    },
    cajasCerradas: {
        type: Array,
        default: () => []
    },
    cajaUsuario: {
        type: Object,
        default: () => { }
    }
});

const existeCajasAbiertas = computed(() => props.cajasAbiertas.length > 0);

const ingresosAcumulados = ref(0);

const saldoEsperado = (monto) => {
    const montoInicial = Number(monto ?? 0);
    const ingresos = Number(ingresosAcumulados.value ?? 0);

    const total = montoInicial + ingresos;
    return Number.isNaN(total) ? 0 : total;
};


//fecha y hora de apertura de la caja abierta
const horaApertura = (fechaApertura) => {
    return formatDateTimeSplit(fechaApertura).hora;
}

const fechaApertura = (fechaApertura) => {
    return formatDateTimeSplit(fechaApertura).fecha;
}


/*


const saldoEsperado = computed(() => {
    const montoInicial = Number(existeCajaAbierta.value?.monto_inicial ?? 0);
    const ingresos = Number(ingresosAcumulados.value ?? 0);

    const total = montoInicial + ingresos;
    return Number.isNaN(total) ? 0 : total;
}); */


//fecha y hora de apertura de la caja abierta


</script>

<template>
    <AppLayout title="Cerrar Caja">
        <template #header>
            <h2 class="font-semibold text-white text-lg leading-tight">
                <Link :href="route('cajas.cerrar')" class="hover:text-rose-200">Cerrar Caja </Link>
            </h2>
        </template>
        <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
            <div class="flex items-center justify-between mb-6">
                <TextInput v-if="existeCajasAbiertas === true" id="search" type="text" class="mr-3 block w-full max-w-md" placeholder="Buscar cajas..."
                    autocomplete="search" />
            </div>
            <!-- cajas -->
            <div class="flex flex-col gap-5">
                <!-- en caso de que no haya caja abierta -->
                <section v-if="!existeCajasAbiertas" class="px-6 bg-white w-full rounded-lg sm:shadow-md lg:px-8">
                    <div class="py-3 border-b-2 flex items-center justify-between">
                        <span class="text-gray-600 font-semibold">Estado de Caja</span>
                        <div
                            class="inline-flex justify-center px-3 py-1 rounded-2xl text-xs font-medium bg-red-200 text-red-400 border border-red-400">
                            Sin caja abierta
                        </div>
                    </div>
                    <div class="pt-6 flex flex-col items-center">
                        <div
                            class="h-20 w-20 bg-caja-cerrar-gradiente rounded-full shadow flex items-center justify-center">
                            <Icon class="h-12 w-12 fill-white" name="cerrar_caja" />
                        </div>
                        <h3 class="pt-3 font-medium text-gray-600">No Tienes una caja abierta</h3>
                        <p class="pt-2 font-medium text-sm text-rose-400 italic">
                            No tienes una caja abierta, para poder cerrar una caja primero debes abrirla.
                        </p>
                        <div class="w-full py-3 mt-2 border-t-2 bg-gray-50">
                            <Link :href="route('cajas.create')"
                                class="inline-flex w-full py-2 text-white font-medium text-sm relative overflow-hidden justify-center rounded-2xl bg-escuela-gradiente shadow transition group">
                                <!-- Capa blanca transparente en hover -->
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity">
                                </span>
                                Abrir Caja
                            </Link>
                        </div>
                    </div>
                </section>
                <!-- en caso de que haya una caja abierta -->
                <template v-else>
                    <section v-for="cajaAbierta in cajasAbiertas" :key="cajaAbierta.id"
                        class="px-6 bg-white w-full rounded-lg sm:shadow-md lg:px-8">
                        <div class="py-3 border-b-2 flex items-center justify-between">
                            <span class="text-gray-600 font-semibold">Estado de Caja</span>
                            <div
                                class="inline-flex justify-center px-3 py-1 rounded-2xl text-xs font-medium bg-green-200 text-green-400 border border-green-400">
                                caja abierta
                            </div>
                        </div>
                        <!-- datos de la caja y el cajero -->
                        <div class="pt-4 pb-3 border-b-2 flex items-center justify-between">
                            <div>
                                <h3 class="font-medium text-gray-600">
                                    {{ `CAJA #${cajaAbierta.id}` }} .
                                    <span class="text-xs italic">
                                        {{ `abierto ${fechaApertura(cajaAbierta.fecha_apertura)} a las ${horaApertura(cajaAbierta.fecha_apertura)} hs.` }}
                                    </span>
                                </h3>
                                <div class="pt-3 font-medium text-gray-600">
                                    <span class="">
                                        {{ cajaAbierta.cajero.persona.nombre }}
                                        {{ cajaAbierta.cajero.persona.apellido }}
                                    </span> .
                                    <span class="text-xs italic">Cajero Responsable</span>
                                </div>
                            </div>
                            <div class="text-end">
                            <span class="text-lg text-emerald-700 font-bold">
                                G. {{ cajaAbierta.monto_inicial }}
                            </span>
                            <div class="text-xs font-medium text-gray-600">Monto Inicial</div>
                        </div>
                        </div>
                        <div class="pt-4 pb-3 border-b-2 flex items-center justify-between">
                            <div>
                            <span class="text-lg text-emerald-700 font-bold">
                                G. {{ ingresosAcumulados }}
                            </span>
                            <div class="text-xs font-medium text-gray-600">Ingresos Acumulados</div>
                        </div>
                        <div class="text-end">
                            <span class="text-lg text-emerald-700 font-bold">
                                G. {{ saldoEsperado(cajaAbierta.monto_inicial) }}
                            </span>
                            <div class="text-xs font-medium text-gray-600">Saldo Esperado</div>
                        </div>
                        </div>
                        <div class="py-3">
                            <Link :href="route('cajas.show', cajaAbierta.id)"
                            class="inline-flex w-full py-2 mt-2 text-white font-medium text-sm relative overflow-hidden justify-center rounded-2xl bg-caja-cerrar-gradiente shadow transition group">
                            <span aria-hidden="true"
                                class="pointer-events-none absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity">
                            </span>
                            Cerrar Caja
                        </Link>
                        </div>
                    </section>
                </template>
            </div>
            <!-- tabla -->
            <div class="overflow-hidden sm:rounded-lg">
                <div class="max-w-7xl">
                    <div class="w-full overflow-x-auto rounded-md">
                        <table
                            class="w-full whitespace-nowrap border-separate border-spacing-y-2 text-sm rounded-md shadow-md">
                            <tbody>
                                <tr 
                                    class="hover:bg-gray-200 transition-colors shadow group">
                                    <td class="border-t max-w-7 bg-white rounded-l-xl group-hover:bg-gray-100">
                                        <!-- <Link :href="route('roles.show', role.slug)"
                                            class="flex items-center px-6 py-4 focus:text-indigo-500">
                                           cvzcvzc
                                        </Link> -->
                                    </td>
                                    <td class="border-t bg-white group-hover:bg-gray-100">
                                        <!-- <Link :href="route('roles.show', role.slug)"
                                            class="px-6 py-4 flex flex-col font-medium focus:text-indigo-500">
                                            {{ role.nombre }}
                                            <div class="text-sm font-normal text-gray-600">
                                                {{ role.descripcion }}
                                            </div>
                                        </Link> -->
                                    </td>
                                    <td class="w-px border-t bg-white rounded-r-xl group-hover:bg-gray-100">
                                      <!--   <Link :href="route('roles.show', role.slug)"
                                            class="flex items-center px-4 group" tabindex="-1">
                                            <icon name="cheveron-right"
                                                class="block w-6 h-6 fill-gray-400 group-focus:fill-indigo-600" />
                                        </Link> -->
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
