<script setup>
import { Link, Head } from "@inertiajs/vue3";
import { watch, computed, ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import { slugify } from "@/Utils/Helpers";
import AppLayout from "@/Layouts/AppLayout.vue";
import TextInput from '@/Components/TextInput.vue';
import SelectInput from "@/Components/SelectInput.vue";
import Icon from '@/Components/Icon.vue';
import TextArea from '@/Components/TextArea.vue';
import LoadingButton from '@/Components/LoadingButton.vue';

const props = defineProps({
    caja: {
        type: Object,
        default: () => { }
    },
    padres: {
        type: Array,
        default: () => []
    },
    matriculaciones: {
        type: Array,
        default: () => []
    },
    errors: Object,
    /*  niveles: Array,
     */
});

const form = useForm({
    numero_recibo: "",
    fecha_pago: "",
    metodo_pago: "",
    monto_pagado: "",
    cuota_id: null,
    matriculacione_id: null,
    padre_id: null,
    caja_id: props.caja.id
});

const alumnosMatriculados = computed(() =>
    props.matriculaciones.map((matriculacione) => ({
        id: matriculacione.id,
        nombreCompleto: `${matriculacione.alumno.persona?.nombre ?? ''} ${matriculacione.alumno.persona?.apellido ?? ''}`.trim(),
    }))
);

const mostrarNombrePadre = ref("");
const mostrarCursoGrado = ref("");
const mostrarCostoMatricula = ref("");


const mostrarPadre = () => {
    console.log('pruieba')
}

watch(
    () => form.matriculacione_id,
    (matriculacioneIdNuevo) => {
        if (!matriculacioneIdNuevo) {
            form.padre_id = null;
            mostrarNombrePadre.value = '';
            return;
        }

        const matricula = props.matriculaciones.find(
            (item) => Number(item.id) === Number(matriculacioneIdNuevo)
        );

        const persona = matricula?.padre?.persona;

        form.padre_id = matricula?.padre_id ?? null;
        mostrarNombrePadre.value = persona
            ? `${persona.nombre ?? ''} ${persona.apellido ?? ''}`.trim()
            : '';
    }
);

const submit = () => {
    form.post(route("cobros.matriculas.store"), {
        preserveScroll: true,
    });
};

</script>
<template>
    <div>
        <AppLayout>

            <Head title="Cobro Matrículas" />

            <template #header>
                <h2 class="font-semibold text-white text-lg leading-tight flex items-center">
                    <Link :href="route('cajas.abrir')" class="hover:text-rose-200 mr-2">
                        Cajas Abiertas
                    </Link>
                    <icon name="cheveron-right" class="block w-4 h-4 fill-white mr-2" />
                    <Link class="hover:text-rose-200 capitalize">
                        Cobro de Matrículas
                    </Link>
                </h2>
            </template>

            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
                <div class="px-6 bg-white overflow-hidden shadow-xl lg:px-8 sm:rounded-lg">
                    <form @submit.prevent="submit" class="w-full">
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                Información de la matrícula
                            </h3>
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- alumno -->
                                <select-input class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Alumno"
                                    v-model="form.matriculacione_id" id="matriculacione_id" is-mandatory
                                    :error="errors.matriculacione_id">
                                    <option :value="null" />
                                    <option v-for="alumno in alumnosMatriculados" :key="alumno.id" :value="alumno.id">
                                        {{ alumno.nombreCompleto }}
                                    </option>
                                </select-input>
                                <!-- padre -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Padre / Encargado"
                                    v-model="mostrarNombrePadre" id="padre_id" is-mandatory :error="errors.padre_id"" />
                                <!-- curso - Grado -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Curso / Grado"
                                    v-model="mostrarCursoGrado" id="curso_grado_id" is-mandatory :error="errors.curso_grado_id"" />
                                <!-- monto matrícula -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Costo Matrícula"
                                    v-model="mostrarCostoMatricula" id="costo_matricula" is-mandatory :error="errors.costo_matricula"" />
                                <!-- curso - Grado -->
                                <!--  <select-input class=" pb-8 w-full" is-mandatory label="Curso / Grado"
                                    v-model="form.curso_grado" id="curso_grado" :error="errors.curso_grado">
                                    <option :value="null" />
                                </select-input> -->
                            </div>
                        </div>
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                Información de la matrícula
                            </h3>
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- numero recibo -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Recibo N°"
                                    v-model="form.numero_recibo" id="numero_recibo" is-mandatory
                                    :error="errors.numero_recibo"" />
                                <!-- fecha pago -->
                                <text-input type="date" class="pb-8 w-full lg:w-1/2" label="Fecha Pago"
                                    v-model="form.fecha_pago" id="fecha_pago" is-mandatory :error="errors.fecha_pago"" />
                                <!-- metodo_pago -->
                                <select-input class=" pb-8 w-full lg:w-1/2 lg:pr-6" label="Método"
                                    v-model="form.metodo_pago" id="metodo_pago" is-mandatory
                                    :error="errors.metodo_pago">
                                    <option :value="null" />
                                    <option value="efectivo"> Efectivo </option>
                                    <option value="Transferencia"> Transferencia </option>
                                    <!-- <option value="Noche"> Noche </option>
                                    <option value="Mixto"> Mixto </option> -->
                                    </select-input>
                                    <!-- monto_pago -->
                                    <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Monto"
                                        v-model="form.monto_pagado" id="monto_pagado" is-mandatory
                                        :error="errors.monto_pagado"" />      
                            </div>
                        </div>
                        <div class=" py-4 border-t-2 mt-2 flex items-center bg-gray-50">
                                        <loading-button :loading="form.processing"
                                            class="ml-auto bg-sky-700 hover:bg-sky-600" type="submit">
                                            Guardar
                                        </loading-button>
                            </div>
                    </form>

                </div>
            </div>
        </AppLayout>
    </div>
</template>