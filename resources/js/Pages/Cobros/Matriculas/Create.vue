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
import TextDateInput from "@/Components/TextDateInput.vue";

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
    cuota_id: null, //va ir null
    matriculacione_id: null,
    padre_id: null,
    caja_id: props.caja.id
});

//variable para la búsqueda de alumnos matriculados
const busquedaAlumno = ref("");
const mostrarNombrePadre = ref("");
const mostrarCursoGrado = ref("");
const mostrarCostoMatricula = ref("");
const mostrarSugerenciaAlumnos = ref(false);
const disabledBusquedaAl = ref(false);

//opciones de búsqueda
const opcionesBusquedaAlumnos = computed(() =>
    props.matriculaciones.map((matriculacione) => ({
        id: matriculacione.id,
        montoMatricula: `${matriculacione.monto_matricula} Gs.`,
        nombreCompleto: `${matriculacione.alumno.persona?.nombre ?? ''} ${matriculacione.alumno.persona?.apellido ?? ''}`.trim(),
        numeroDocumento: `${matriculacione.alumno.persona?.numero_documento ?? ''}`,
        padre_id: matriculacione.padre.id,
        nombreCompletoPadre: `${matriculacione.padre.persona?.nombre ?? ''} ${matriculacione.padre.persona?.apellido ?? ''}`.trim(),
        curso_grado_id: matriculacione.curso_grado.id,
        cursoGrado: `${matriculacione.curso_grado.nombre ?? ''}`
    }))
);

//sugerencias alumnos
const sugerenciasAlumnos = computed(() => {
    const termino = busquedaAlumno.value.trim().toLowerCase();

    if (!termino || !mostrarSugerenciaAlumnos.value) {
        return [];
    }

    return opcionesBusquedaAlumnos.value
        .filter((item) =>
            item.nombreCompleto.toLowerCase().includes(termino) ||
            item.numeroDocumento.toLowerCase().includes(termino)
        )
        .slice(0, 5);
});

//seleccionar la sugerencia de alumnos
const seleccionarSugerenciaAlumnos = (item) => {
    //mostramos el nombre del alumnmo en pantalla
    busquedaAlumno.value = item.nombreCompleto || item.numeroDocumento;

    //mostramos el nombre del padre en pantalla
    mostrarNombrePadre.value = item.nombreCompletoPadre || item.numeroDocumento;

    //mostramos el curso en el que se está matriculando
    mostrarCursoGrado.value = item.cursoGrado || item.curso_grado_id;

    //mostramos el costo de la matrícula
    mostrarCostoMatricula.value = item.montoMatricula || item.id

    //ocultamos las sugerencias
    mostrarSugerenciaAlumnos.value = false;

    //deshabilitamos el campo
    disabledBusquedaAl.value = true;

    //almacenamos el id de matriculaciones
    form.matriculacione_id = item.id;

    //almacenamos el id de padre
    form.padre_id = item.padre_id;
};

//limpiar campos
const limpiarCampoAl = () => {
    //limpiamos el campo alumno
    busquedaAlumno.value = "";

    //deshabilitamos el campo
    disabledBusquedaAl.value = false;

    //limpiamos el campo de padres
    mostrarNombrePadre.value = "";

    //limpiamos el campo de curso grado
    mostrarCursoGrado.value = "";

    //limpiar el campo mostrar monto matrícula
    mostrarCostoMatricula.value = "";

    //limpiamos el campo matriculacione_id
    form.matriculacione_id = null;

    //limpiamos el campo padre_id
    form.padre_id = null;
}

const submit = () => {
    form.post(route("cobros.matriculas.store", props.caja.id), {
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

            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full">
                <div class="px-6 bg-white overflow-hidden shadow-xl lg:px-8 sm:rounded-lg">
                    <form @submit.prevent="submit" class="w-full">
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                Información de la matrícula
                            </h3>
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- alumno -->
                                <div class="pb-8 w-full lg:w-1/2 lg:pr-6">
                                    <!-- Etiqueta -->
                                    <label for="matriculacione_id" class="block text-gray-600 text-sm">
                                        Alumno <span class="text-red-500 font-bold">(*)</span>
                                    </label>
                                    <!-- Input y botón -->
                                    <div class="relative">
                                        <input ref="input" type="text" name="matriculacione_id" v-model="busquedaAlumno"
                                            @input="mostrarSugerenciaAlumnos = true" :disabled="disabledBusquedaAl"
                                            placeholder="escribe nombre o número de documento..." id="matriculacione_id"
                                            autocomplete="off" @focus="mostrarSugerenciaAlumnos = true"
                                            :class="{ 'bg-gray-200': disabledBusquedaAl }"
                                            class="border-gray-300 w-full pr-10 focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic">
                                        <!-- botón cerrar -->
                                        <button type="button" v-if="disabledBusquedaAl" @click.prevent="limpiarCampoAl"
                                            class="w-6 h-6 flex items-center justify-center bg-gray-300 hover:bg-gray-400 rounded-full absolute right-2 top-1/2 -translate-y-1/2">
                                            <Icon name="cerrar" class="w-3 h-3 fill-white" />
                                        </button>
                                        <!-- lista de sugerencias -->
                                        <ul v-if="sugerenciasAlumnos.length > 0"
                                            class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-md shadow-lg max-h-60 overflow-y-auto divide-y divide-gray-100">
                                            <li v-for="item in sugerenciasAlumnos" :key="item.id"
                                                @mousedown.prevent="seleccionarSugerenciaAlumnos(item)"
                                                class="px-3 py-2 cursor-pointer hover:bg-sky-50 flex items-center justify-between text-sm">
                                                <div>
                                                    <p class="font-medium text-gray-800">
                                                        {{ item.nombreCompleto || 'Sin nombre' }}
                                                    </p>
                                                    <p class="text-xs text-gray-500">{{ item.numeroDocumento }}</p>
                                                </div>
                                                <span class="text-xs text-sky-600 font-medium">Seleccionar</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- padre -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Padre / Encargado"
                                    v-model="mostrarNombrePadre" :disabled="true" id="padre_id" is-mandatory :error="errors.padre_id"" />
                                <!-- curso - Grado -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Curso / Grado"
                                    v-model="mostrarCursoGrado" :disabled="true" id="curso_grado_id" is-mandatory :error="errors.curso_grado_id"" />
                                <!-- monto matrícula -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Costo Matrícula"
                                    v-model="mostrarCostoMatricula" :disabled="true"  id="costo_matricula" is-mandatory :error="errors.costo_matricula"" />
                            </div>
                        </div>
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                Información del Cobro de la Matrícula
                            </h3>
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- numero recibo -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Recibo N°"
                                    v-model="form.numero_recibo" id="numero_recibo" is-mandatory
                                    :error="errors.numero_recibo"" />
                                <!-- fecha pago -->
                                <text-date-input type="date" class="pb-8 w-full lg:w-1/2" label="Fecha Pago"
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