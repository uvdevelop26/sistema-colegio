<script setup>
import { Link, Head } from "@inertiajs/vue3";
import { ref, onMounted, onUnmounted } from "vue";
import { useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import TextInput from '@/Components/TextInput.vue';
import Icon from '@/Components/Icon.vue';
import SelectInput from "@/Components/SelectInput.vue";
import TextArea from '@/Components/TextArea.vue';
import LoadingButton from '@/Components/LoadingButton.vue';


const props = defineProps({
    cajeros: {
        type: Array,
        default: () => []
    },
    errors: Object,
});

const form = useForm({
    monto_inicial: "",
    monto_final: null,
    fecha_apertura: "",
    fecha_cierre: null,
    estado: "abierta",
    observacion: "",
    cajero_id: ""
});

const obtenerFechaLocal = (date = new Date()) => {
    const yyyy = date.getFullYear();
    const mm = String(date.getMonth() + 1).padStart(2, "0");
    const dd = String(date.getDate()).padStart(2, "0");
    return `${yyyy}-${mm}-${dd}`;
};

const obtenerHoraConSegundos = (date = new Date()) => {
    return date.toLocaleTimeString("es-PY", {
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit",
        hour12: false,
    });
};

const ahora = new Date();
const fechaActual = ref(obtenerFechaLocal(ahora));
const horaActual = ref(obtenerHoraConSegundos(ahora));

let intervaloReloj = null;

const actualizarReloj = () => {
    const now = new Date();
    fechaActual.value = obtenerFechaLocal(now);
    horaActual.value = obtenerHoraConSegundos(now);
};

onMounted(() => {
    actualizarReloj();
    intervaloReloj = setInterval(actualizarReloj, 1000);
});

onUnmounted(() => {
    if (intervaloReloj) {
        clearInterval(intervaloReloj);
    }
});

const submit = () => {
    // Asegura enviar la fecha y hora exacta del momento de apertura
    const now = new Date();
    form.fecha_apertura = `${obtenerFechaLocal(now)} ${obtenerHoraConSegundos(now)}`;

    form.post(route("cajas.store"), {
        preserveScroll: true,
    });
};

</script>
<template>
    <div>
        <AppLayout>

            <Head title="Abrir Caja" />

            <template #header>
                <h2 class="font-semibold text-white text-lg leading-tight flex items-center">
                    <Link :href="route('cajas.abrir')" class="hover:text-rose-200 mr-2">Cajas </Link>
                    <icon name="cheveron-right" class="block w-4 h-4 fill-white mr-2" />
                    <Link class="hover:text-rose-200 capitalize">
                        Abrir Caja
                    </Link>
                </h2>
            </template>

            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="px-6 lg:px-8 w-full">
                        <form @submit.prevent="submit" class="w-full">
                            <div class="w-full py-2">
                                <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                    Información de la Apertura
                                </h3>
                                <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                    <!-- fecha Apertura -->
                                    <div class="pb-8 w-full lg:w-1/2 lg:pr-6">
                                        <label for="fecha_apertura" class="text-gray-600 text-sm">
                                            Fecha de Apertura <span class="text-red-500 font-bold text-sm">(*)</span>
                                        </label>
                                        <div class="relative">
                                            <input type="text" id="fecha_apertura" name="fecha_apertura"
                                                v-model="fechaActual"
                                                class="border-gray-300 bg-gray-200 w-full focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic"
                                                disabled />
                                            <Icon name="calendario"
                                                class="w-7 h-7 fill-gray-600 absolute right-2 top-1/2 -translate-y-1/2" />
                                        </div>
                                    </div>
                                    <!-- Hora apertura -->
                                    <div class="pb-8 w-full lg:w-1/2 lg:pr-6">
                                        <label for="hora_apertura" class="text-gray-600 text-sm">
                                            Hora de Apertura <span class="text-red-500 font-bold text-sm">(*)</span>
                                        </label>
                                        <div class="relative">
                                            <input type="text" id="hora_apertura" name="hora_apertura"
                                                v-model="horaActual"
                                                class="border-gray-300 bg-gray-200 w-full focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic"
                                                disabled />
                                            <Icon name="reloj"
                                                class="w-7 h-7 fill-gray-600 absolute right-2 top-1/2 -translate-y-1/2" />
                                        </div>
                                    </div>
                                    <!-- cajero -->
                                    <select-input class="pb-8 w-full" label="Cajero Responsable"
                                        v-model="form.cajero_id" id="cajero_id" is-mandatory :error="errors.cajero_id">
                                        <option :value="null" />
                                        <option v-for="cajero in cajeros" :key="cajero.id" :value="cajero.id">
                                            {{ cajero.persona.nombre }} {{ cajero.persona.apellido }}
                                        </option>
                                    </select-input>
                                </div>
                            </div>
                            <div class="w-full py-2">
                                <h3 class="py-3 border-b-2 text-gray-600 font-semibold">Configuración del Fondo Inicial
                                </h3>
                                <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                    <!-- monto inicial -->
                                    <text-input type="number" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Monto Inicial"
                                        v-model="form.monto_inicial" id="monto_inicial" is-mandatory
                                        :error="errors.monto_inicial"" />
                                        <!-- estado -->
                                    <select-input class=" pb-8 w-full lg:w-1/2" label="Estado" :disabled="true" v-model="form.estado"
                                        id="estado" is-mandatory :error="errors.estado">
                                        <option :value="null" />
                                        <option value="abierta">Abierta</option>
                                        <option value="cerrada">Cerrada</option>
                                    </select-input>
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
                                    Confirmar Apertura
                                </loading-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </AppLayout>
    </div>
</template>