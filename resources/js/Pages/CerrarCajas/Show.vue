<script setup>
import { Link, Head } from "@inertiajs/vue3";
import { slugify, formatDateTimeSplit } from '@/Utils/Helpers';
import { useForm } from "@inertiajs/vue3";
import { watch, ref } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import TextInput from '@/Components/TextInput.vue';
import Icon from '@/Components/Icon.vue';
import SelectInput from "@/Components/SelectInput.vue";
import TextArea from '@/Components/TextArea.vue';
import LoadingButton from '@/Components/LoadingButton.vue';
import TextDateInput from "@/Components/TextDateInput.vue";

const props = defineProps({
    caja: {
        type: Array,
        default: () => []
    },
    cajeros: {
        type: Array,
        default: () => []
    },
    errors: Object,
});

const form = useForm({
    _method: "PUT",
    id: props.caja.id,
    monto_inicial: props.caja.monto_inicial,
    monto_final: props.caja.monto_final, //va ir nulo
    fecha_apertura: props.caja.fecha_apertura,
    fecha_cierre: props.caja.fecha_cierre, //va ir nulo
    estado: "cerrada",
    observacion: props.caja.observacion,
    cajero_id: props.caja.cajero_id
});


const resultado = ref(formatDateTimeSplit(props.caja.fecha_apertura));

console.log(resultado.value.fecha)

const update = () => {
    form.post(route("cajas.update", form), {
        preserveScroll: true,
    });
};

</script>
<template>
    <div>
        <AppLayout>

            <Head title="Cerrar Caja" />

            <template #header>
                <h2 class="font-semibold text-white text-lg leading-tight flex items-center">
                    <Link :href="route('cajas.cerrar')" class="hover:text-rose-200 mr-2">Cajas </Link>
                    <icon name="cheveron-right" class="block w-4 h-4 fill-white mr-2" />
                    <Link class="hover:text-rose-200 capitalize">
                        Cerrar Caja
                    </Link>
                </h2>
            </template>

            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="px-6 lg:px-8 w-full">
                        <form @submit.prevent="update" class="w-full">
                            <div class="w-full py-2">
                                <h3 class="py-3 border-b-2 text-gray-600 font-semibold">Información del Cierre de Caja
                                </h3>
                                <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                    <!-- fecha Apertura -->
                                    <div class="pb-8 w-full lg:w-1/2 lg:pr-6">
                                        <label for="fecha_apertura" class="text-gray-600 text-sm">
                                            Fecha de Apertura <span class="text-red-500 font-bold text-sm">(*)</span>
                                        </label>
                                        <div class="relative">
                                            <input type="text" id="fecha_apertura" name="fecha_apertura"
                                                v-model="resultado.fecha"
                                                class="border-gray-300 bg-gray-200 w-full focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic"
                                                disabled />
                                            <Icon name="calendario"
                                                class="w-7 h-7 fill-gray-600 absolute right-2 top-1/2 -translate-y-1/2" />
                                        </div>
                                    </div>
                                    <!-- Hora apertura -->
                                    <div class="pb-8 w-full lg:w-1/2">
                                        <label for="hora_apertura" class="text-gray-600 text-sm">
                                            Hora de Apertura <span class="text-red-500 font-bold text-sm">(*)</span>
                                        </label>
                                        <div class="relative">
                                            <input type="text" id="hora_apertura" name="hora_apertura"
                                                v-model="resultado.hora"
                                                class="border-gray-300 bg-gray-200 w-full focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic"
                                                disabled />
                                            <Icon name="reloj"
                                                class="w-7 h-7 fill-gray-600 absolute right-2 top-1/2 -translate-y-1/2" />
                                        </div>
                                    </div>
                                    <!-- cajero -->
                                    <select-input class=" pb-8 w-full lg:w-1/2 lg:pr-6" :disabled="true"
                                        label="Cajero Responsable" v-model="form.cajero_id" id="cajero_id" is-mandatory
                                        :error="errors.cajero_id">
                                        <option :value="null" />
                                        <option v-for="cajero in cajeros" :key="cajero.id" :value="cajero.id">
                                            {{ cajero.persona.nombre }} {{ cajero.persona.apellido }}
                                        </option>
                                    </select-input>
                                    <!-- fecha cierre -->
                                    <text-date-input type="date" class="pb-8 w-full lg:w-1/2" label="Fecha Cierre"
                                        v-model="form.fecha_cierre" id="fecha_cierre" is-mandatory :error="errors.fecha_cierre"" />    
                                </div>
                            </div>
                            <div class="w-full py-2">
                                <h3 class="py-3 border-b-2 text-gray-600 font-semibold">Configuración del Fondo Final
                                </h3>
                                <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                    <!-- monto inicial -->
                                    <text-input type="number" class="pb-8 pr-6 w-full lg:w-1/2" :disabled="true"
                                        label="Monto Inicial" v-model="form.monto_inicial" id="monto_inicial"
                                        is-mandatory :error="errors.monto_inicial"" />
                                    <!-- estado -->
                                    <select-input class=" pb-8 pr-6 w-full lg:w-1/2" :disabled="true" label="Estado"
                                        v-model="form.estado" id="estado" is-mandatory :error="errors.estado">
                                        <option :value="null" />
                                        <option value="abierta">Abierta</option>
                                        <option value="cerrada">Cerrada</option>
                                    </select-input>
                                    <!-- monto final -->
                                    <text-input type="number" class="pb-8 pr-6 w-full" label="Monto Final"
                                        v-model="form.monto_final" id="monto_final" is-mandatory :error="errors.monto_final"" />   
                                </div>
                            </div>
                            <div class="w-full py-2">
                                <!-- observación -->
                                <text-area id="observacion" class="pb-8 w-full" label="Observación"
                                    v-model="form.observacion" :error="errors.observacion">
                                </text-area>
                            </div>

                            <div class=" border-t-2 py-4 mt-2 flex items-center bg-gray-50">
                                <loading-button :loading="form.processing" class="ml-auto bg-sky-700 hover:bg-sky-600"
                                    type="submit">
                                    Confirmar Cierre
                                </loading-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </AppLayout>
    </div>
</template>