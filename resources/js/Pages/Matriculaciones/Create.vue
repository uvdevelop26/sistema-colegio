<script setup>
import { Link, Head } from "@inertiajs/vue3";
import { slugify } from '@/Utils/Helpers';
import { watch, ref, computed, reactive } from "vue";
import { useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import TextInput from '@/Components/TextInput.vue';
import SelectInput from "@/Components/SelectInput.vue";
import Icon from '@/Components/Icon.vue';
import TextDateInput from "@/Components/TextDateInput.vue";
import TextArea from '@/Components/TextArea.vue';
import LoadingButton from '@/Components/LoadingButton.vue';
import Modal from "@/Components/Modal.vue";

const props = defineProps({
    alumnos: {
        type: Array,
        default: () => []
    },
    padres: {
        type: Array,
        default: () => []
    },
    cursoGrados: {
        type: Array,
        default: () => []
    },
    paises: {
        type: Array,
        default: () => []
    },
    ciudades: {
        type: Array,
        default: () => []
    },
    errors: Object,
});

//form principal de matricuaciones
const form = useForm({
    anio_lectivo: "",
    fecha_matricula: "",
    monto_matricula: "",
    estado_pago: "",
    observacion: "",
    alumno_id: "",
    padre_id: "",
    curso_grado_id: "",
});

//form de alumnos
const formAlumnos = ref({
    nombre: "",
    apellido: "",
    sexo: "",
    tipo_documento: "",
    numero_documento: "",
    fecha_nacimiento: "",
    correo: "",
    telefono: "",
    direccion: "",
    ciudade_id: "",
});

//form de padres
const formPadres = ref({
    //TABLA PERSONAS
    nombre: "",
    apellido: "",
    sexo: "",
    tipo_documento: "",
    numero_documento: "",
    fecha_nacimiento: "",
    correo: "",
    telefono: "",
    direccion: "",
    ciudade_id: "",
    paise_id: "",
    //TABLA PADRES
    parentesco: "",
    observacion: ""
})

//errores de respuesta
const erroresAlumnos = ref({});
const erroresPadres = ref({});

//variables busqueda de alumnos
const busquedaAlumno = ref("");
const mostrarSugerenciaAlumnos = ref(false);
const disabledBusquedaAl = ref(false);

//variables busqueda de padres
const busquedaPadre = ref("");
const mostrarSugerenciaPadres = ref(false);
const disableBusquedaPadre = ref(false);

//variable para abrir modal
const mostrarModalNuevoAlumno = ref(false);
const mostrarModalNuevoPadre = ref(false);

//opciones de búsqueda padres y alumnos
const opcionesBusquedaAlumnos = computed(() =>
    props.alumnos.map((alumno) => ({
        id: alumno.id,
        nombreCompleto: `${alumno.persona?.nombre ?? ''} ${alumno.persona?.apellido ?? ''}`.trim(),
        numeroDocumento: `${alumno.persona?.numero_documento ?? ''}`
    }))
);

const opcionesBusquedaPadres = computed(() =>
    props.padres.map((padre) => ({
        id: padre.id,
        nombreCompleto: `${padre.persona?.nombre ?? ''} ${padre.persona?.apellido ?? ''}`.trim(),
        numeroDocumento: `${padre.persona?.numero_documento ?? ''}`
    }))
);

//sugerencias alumnos y padres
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

const sugerenciasPadres = computed(() => {
    const termino = busquedaPadre.value.trim().toLowerCase();

    if (!termino || !mostrarSugerenciaPadres.value) {
        return [];
    }

    return opcionesBusquedaPadres.value
        .filter((item) =>
            item.nombreCompleto.toLowerCase().includes(termino) ||
            item.numeroDocumento.toLowerCase().includes(termino)
        )
        .slice(0, 5);
});

//seleccionar las sugerencias padres y/o alumnos
const seleccionarSugerenciaAlumnos = (item) => {
    //mostramos la búsqueda en la pantalla
    busquedaAlumno.value = item.nombreCompleto || item.numeroDocumento;

    //ocultamos las sugerencias
    mostrarSugerenciaAlumnos.value = false;

    //deshabilitamos el campo
    disabledBusquedaAl.value = true;

    //almacenamos el id en el objeto form
    form.alumno_id = item.id
};

const seleccionarSugerenciaPadres = (item) => {
    //mostramos la búsqueda en la pantalla
    busquedaPadre.value = item.nombreCompleto || item.numeroDocumento;

    //ocultamos las sugerencias
    mostrarSugerenciaPadres.value = false;

    //deshabilitamos el campo
    disableBusquedaPadre.value = true;

    //almacenamos el id en el objeto form
    form.padre_id = item.id
};

//limpiar campos
const limpiarCampoAl = () => {
    //limpiamos el campo
    busquedaAlumno.value = "";

    //habilitamos el campo
    disabledBusquedaAl.value = false;

    //limpiamos campo de formulario
    form.alumno_id = null;
}

const limpiarCampoPadre = () => {
    //limpiar el campo
    busquedaPadre.value = "";

    //deshabilitar el campo
    disableBusquedaPadre.value = false;

    //limpiar campo del formulario
    form.padre_id = null;
}

//guardar matriculación
const submit = () => {
    form.post(route("matriculaciones.store"), {
        preserveScroll: true,
    });
};

//guardar alumno usando fetch
const submitAlumno = async () => {
    erroresAlumnos.value = {};

    try {
        const response = await fetch(route('alumnos.store'), {
            method: 'POST',
            headers: {
                'content-Type': 'application/json',
                'Accept': 'application/json',
                //obligatorio para evitar error 419
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest',
            },
            //ENVIAR LA COOKIE DE SESION
            credentials: 'same-origin',
            body: JSON.stringify(formAlumnos.value),
        })

        const data = await response.json();

        //si laravel responde error de validación 422

        if(!response.ok){
            if(response.status === 422){
                erroresAlumnos.value = data.errors;
            }
            return;
        }

        //caputar el id que ha devuelto el controlador y en pantalla
        form.alumno_id = data.alumno.id;

        busquedaAlumno.value = `${data.alumno.nombre} ${data.alumno.apellido}`
        disabledBusquedaAl.value = true;

        //cerrar modal y limpiar formulario
        mostrarModalNuevoAlumno.value = false;

        formAlumnos.value = {
            nombre: "",
            apellido: "",
            sexo: "",
            tipo_documento: "",
            numero_documento: "",
            fecha_nacimiento: "",
            correo: "",
            telefono: "",
            direccion: "",
            ciudade_id: "",
        };
    }catch(error){
        console.error('Error al crear alumno:', error)
    }
}

//guardar padres usando fetch
const submitPadre = async () => {
    erroresPadres.value = {};

    try {
        const response = await fetch(route('padres.store'), {
            method: 'POST',
            headers: {
                'content-Type': 'application/json',
                'Accept': 'application/json',
                //obligatorio para evitar error 419
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest',
            },
            //ENVIAR LA COOKIE DE SESION
            credentials: 'same-origin',
            body: JSON.stringify(formPadres.value),
        })

        const data = await response.json();

        //si laravel responde error de validación 422

        if(!response.ok){
            if(response.status === 422){
                erroresPadres.value = data.errors;
            }
            return;
        }

        //caputar el id que ha devuelto el controlador y en pantalla
        form.padre_id = data.padre.id;

        busquedaPadre.value = `${data.padre.nombre} ${data.padre.apellido}`
        disableBusquedaPadre.value = true;

        //cerrar modal y limpiar formulario
        mostrarModalNuevoPadre.value = false;

        formPadres.value = {
            //TABLA PERSONA
            nombre: "",
            apellido: "",
            sexo: "",
            tipo_documento: "",
            numero_documento: "",
            fecha_nacimiento: "",
            correo: "",
            telefono: "",
            direccion: "",
            ciudade_id: "",
            //TABLA PADRES
            parentesco: "",
            observaciones: ""
        };
    }catch(error){
        console.error('Error al crear padre:', error)
    }
}

</script>
<template>
    <div>
        <AppLayout>

            <Head title="Matriculaciones" />

            <template #header>
                <h2 class="font-semibold text-white text-lg leading-tight flex items-center">
                    <Link :href="route('matriculaciones.index')" class="hover:text-rose-200 mr-2">Matriculaciones</Link>
                    <icon name="cheveron-right" class="block w-4 h-4 fill-white mr-2" />
                    <Link class="hover:text-rose-200 capitalize">
                        Nueva Matriculación
                    </Link>
                </h2>
            </template>

            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full">
                <div class="px-6 bg-white overflow-hidden shadow-xl lg:px-8 sm:rounded-lg">
                    <!--  -->
                    <form @submit.prevent="submit">
                        <!-- info del personal -->
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                Información del Alumno
                            </h3>
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- alumno -->
                                <div class="pb-8 w-full lg:w-1/2 lg:pr-6">
                                    <!-- Etiqueta -->
                                    <label for="alumno_id" class="block text-gray-600 text-sm">
                                        Alumno <span class="text-red-500 font-bold">(*)</span>
                                    </label>
                                    <!-- Input y botón -->
                                    <div class="relative">
                                        <input ref="input" type="text" name="alumno_id" v-model="busquedaAlumno"
                                            @input="mostrarSugerenciaAlumnos = true" :disabled="disabledBusquedaAl"
                                            placeholder="escribe nombre o número de documento..." id="alumno_id"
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
                                    <!-- Abrir modal de nuevo alumno -->
                                    <div class="text-end">
                                        <button type="button"
                                            @click="mostrarModalNuevoAlumno = !mostrarModalNuevoAlumno"
                                            class="text-xs underline text-sky-700 hover:text-indigo-500">
                                            añadir alumno
                                        </button>
                                    </div>
                                </div>
                                <!-- padre -->
                                <div class="pb-8 w-full lg:w-1/2">
                                    <!-- Etiqueta -->
                                    <label for="alumno_id" class="block text-gray-600 text-sm">
                                        Padre / Encargado <span class="text-red-500 font-bold">(*)</span>
                                    </label>
                                    <!-- Input y botón -->
                                    <div class="relative">
                                        <input ref="input" type="text" name="padre_id" v-model="busquedaPadre"
                                            @input="mostrarSugerenciaPadres = true" :disabled="disableBusquedaPadre"
                                            placeholder="escribe nombre o número de documento..." id="padre_id"
                                            autocomplete="off" @focus="mostrarSugerenciaPadres = true"
                                            :class="{ 'bg-gray-200': disableBusquedaPadre }"
                                            class="border-gray-300 w-full pr-10 focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic">
                                        <!-- botón cerrar -->
                                        <button type="button" v-if="disableBusquedaPadre"
                                            @click.prevent="limpiarCampoPadre"
                                            class="w-6 h-6 flex items-center justify-center bg-gray-300 hover:bg-gray-400 rounded-full absolute right-2 top-1/2 -translate-y-1/2">
                                            <Icon name="cerrar" class="w-3 h-3 fill-white" />
                                        </button>
                                        <!-- lista de sugerencias -->
                                        <ul v-if="sugerenciasPadres.length > 0"
                                            class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-md shadow-lg max-h-60 overflow-y-auto divide-y divide-gray-100">
                                            <li v-for="item in sugerenciasPadres" :key="item.id"
                                                @mousedown.prevent="seleccionarSugerenciaPadres(item)"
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
                                    <!-- Abrir modal de búsqueda -->
                                    <div class="text-end">
                                        <button type="button" @click="mostrarModalNuevoPadre = !mostrarModalNuevoPadre"
                                            class="text-xs underline text-sky-700 hover:text-indigo-500">
                                            añadir padre o encargado
                                        </button>
                                    </div>
                                </div>
                                <!-- curso - grado -->
                                <select-input class="pb-8 w-full" label="Grado - Curso" v-model="form.curso_grado_id"
                                    id="curso_grado_id" is-mandatory :error="errors.curso_grado_id">
                                    <option :value="null" />
                                    <option v-for="cursoGrado in cursoGrados" :key="cursoGrado.id"
                                        :value="cursoGrado.id">
                                        {{ `${cursoGrado.nombre} - Turno ${cursoGrado.turno}` }}
                                    </option>
                                </select-input>
                            </div>
                        </div>
                        <!-- info de la matrícula -->
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                Información de la Matrícula
                            </h3>
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- fecha matrícula -->
                                <text-date-input type="date" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Fecha"
                                    v-model="form.fecha_matricula" id="fecha_matricula" is-mandatory
                                    :error="errors.fecha_matricula"" />
                                <!-- año lectivo -->
                                <select-input class=" pb-8 w-full lg:w-1/2" label="Año Lectivo"
                                    v-model="form.anio_lectivo" id="anio_lectivo" is-mandatory
                                    :error="errors.anio_lectivo">
                                    <option :value="null" />
                                    <option value="2025"> 2025 </option>
                                    <option value="2026"> 2026 </option>
                                    <option value="2027"> 2027 </option>
                                    </select-input>
                                    <!-- observación -->
                                <text-area id="observacion" class="pb-8 w-full" label="Observación"
                                    v-model="form.observacion" :error="errors.observacion">
                                </text-area>
                            </div>
                        </div>
                        <!-- Información del pago -->
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                Información del Pago
                            </h3>
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- monto -->
                                <text-input type="number" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Monto"
                                    v-model="form.monto_matricula" id="monto_matricula" :error="errors.monto_matricula" " />
                                <!-- estado pago -->
                                <select-input class=" pb-8 w-full lg:w-1/2" label="Estado pago"
                                    v-model="form.estado_pago" id="estado_pago" is-mandatory
                                    :error="errors.estado_pago">
                                    <option :value="null" />
                                    <option value="pendiente"> Pendiente </option>
                                    <option value="parcial"> Parcial </option>
                                    <option value="pagado"> Pagado </option>
                                </select-input>
                            </div>
                        </div>
                        <div class="py-4 border-t-2 mt-2 flex items-center bg-gray-50">
                            <loading-button :loading="form.processing" class="ml-auto bg-sky-700 hover:bg-sky-600"
                                type="submit">
                                Guardar
                            </loading-button>
                        </div>
                    </form>
                </div>
                <!-- modal nuevo alumno -->
                <Modal :show="mostrarModalNuevoAlumno" maxWidth="2xl">
                    <div class="px-6">
                        <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                            Información del Alumno
                        </h3>
                        <form @submit.prevent="submitAlumno">
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- nombre -->
                                <text-input type="text" v-model="formAlumnos.nombre" class="pb-6 w-full lg:w-1/2 lg:pr-4" label="Nombre" id="nombre"
                                    is-mandatory :error="errors.nombre"" />
                                <!-- apellido -->
                                <text-input type="text" v-model="formAlumnos.apellido" class="pb-6 w-full lg:w-1/2" label="Apellido" id="apellido"
                                        is-mandatory :error="errors.apellido"" />
                                <!-- sexo -->
                                <select-input v-model="formAlumnos.sexo" class="pb-6 w-full lg:w-1/2 lg:pr-4" label="Sexo" is-mandatory id="sexo"
                                    :error="errors.sexo">
                                    <option :value="null" />
                                    <option value="F">Femenino</option>
                                    <option value="M">Masculino</option>
                                </select-input>
                                    <!-- tipo documento -->
                                <select-input v-model="formAlumnos.tipo_documento" class="pb-6 w-full lg:w-1/2" label="Tipo Documento" is-mandatory
                                    id="tipo_documento" :error="errors.tipo_documento">
                                    <option :value="null" />
                                    <option value="cedula">Cédula</option>
                                    <option value="pasaporte">Pasaporte</option>
                                    <option value="otro">Otro</option>
                                </select-input>
                                <!-- número documento -->
                                <text-input v-model="formAlumnos.numero_documento" type="text" class="pb-6 w-full lg:w-1/2 lg:pr-4" label="Número Documento"
                                    id="numero_documento" is-mandatory :error="errors.numero_documento"" />
                                <!-- fecha de nacimiento -->
                                <text-date-input v-model="formAlumnos.fecha_nacimiento" class="pb-6 w-full lg:w-1/2" label="Fecha Nacimiento" is-mandatory
                                    id="fecha_nacimiento" :error="errors.fecha_nacimiento"" />
                                <!-- correo -->
                                <text-input type="text" v-model="formAlumnos.correo" class="pb-6 w-full lg:w-1/2 lg:pr-4" label="Correo" id="correo"
                                    :error="errors.correo"" />
                                <!-- telefono -->
                                <text-input type="text" v-model="formAlumnos.telefono" class="pb-6 w-full lg:w-1/2" label="Teléfono" id="telefono"
                                    :error="errors.telefono"" />
                                <!-- país -->
                                <select-input class="pb-6 w-full lg:w-1/2 lg:pr-4" label="Pais"
                                    v-model="form.paise_id" id="pais" :error="errors.paise_id">
                                    <option :value="null" />
                                    <option v-for="paise in paises" :key="paise.id" :value="paise.id">
                                        {{ paise.nombre }}
                                    </option>
                                </select-input>
                                <!-- ciudad -->
                                <select-input v-model="formAlumnos.ciudade_id" class="pb-6 w-full lg:w-1/2" label="Ciudad"
                                    id="ciudad" :error="errors.ciudade_id">
                                    <option :value="null" />
                                    <option v-for="ciudade in ciudades" :key="ciudade.id" :value="ciudade.id">
                                        {{ ciudade.nombre }}
                                    </option>
                                </select-input>
                                <!-- dirección -->
                                <text-area id="direccion" v-model="formAlumnos.direccion" class="pb-6 w-full" label="Dirección"
                                    :error="errors.direccion">
                                </text-area>          
                            </div>
                            <div class="py-4 border-t-2 flex-1 flex items-center justify-center gap-2">
                                <button type="submit"
                                    class="w-28 h-8 text-xs font-medium rounded-2xl text-white bg-sky-700 hover:bg-sky-600">
                                    Guardar
                                </button>
                                <button @click="mostrarModalNuevoAlumno = !mostrarModalNuevoAlumno"
                                    type="button" class="w-28 h-8 text-xs font-medium rounded-2xl text-white bg-gray-600 hover:bg-gray-500">
                                    Cancelar
                                </button>
                            </div>
                        </form>
                    </div>
                </Modal>
                <!-- modal nuevo padre -->
                <Modal :show="mostrarModalNuevoPadre" maxWidth="2xl">
                    <div class="px-6">
                        <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                            Información del Padre o Encargado
                        </h3>
                        <form @submit.prevent="submitPadre">
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- nombre -->
                                <text-input type="text" v-model="formPadres.nombre" class="pb-6 w-full lg:w-1/2 lg:pr-4" label="Nombre" id="nombre"
                                    is-mandatory :error="errors.nombre"" />
                                <!-- apellido -->
                                <text-input type="text" v-model="formPadres.apellido" class="pb-6 w-full lg:w-1/2" label="Apellido" id="apellido"
                                        is-mandatory :error="errors.apellido"" />
                                <!-- sexo -->
                                <select-input v-model="formPadres.sexo" class="pb-6 w-full lg:w-1/2 lg:pr-4"  label="Sexo" is-mandatory id="sexo"
                                    :error="errors.sexo">
                                    <option :value="null" />
                                    <option value="F">Femenino</option>
                                    <option value="M">Masculino</option>
                                </select-input>
                                    <!-- tipo documento -->
                                <select-input v-model="formPadres.tipo_documento" class="pb-6 w-full lg:w-1/2" label="Tipo Documento" is-mandatory
                                    id="tipo_documento" :error="errors.tipo_documento">
                                    <option :value="null" />
                                    <option value="cedula">Cédula</option>
                                    <option value="pasaporte">Pasaporte</option>
                                    <option value="otro">Otro</option>
                                </select-input>
                                <!-- número documento -->
                                <text-input type="text" v-model="formPadres.numero_documento" class="pb-6 w-full lg:w-1/2 lg:pr-4" label="Número Documento"
                                    id="numero_documento" is-mandatory :error="errors.numero_documento"" />
                                <!-- fecha de nacimiento -->
                                <text-date-input v-model="formPadres.fecha_nacimiento" class="pb-6 w-full lg:w-1/2" label="Fecha Nacimiento" is-mandatory
                                    id="fecha_nacimiento" :error="errors.fecha_nacimiento"" />
                                <!-- correo -->
                                <text-input type="text" v-model="formPadres.correo" class="pb-6 w-full lg:w-1/2 lg:pr-4" label="Correo" id="correo"
                                    :error="errors.correo"" />
                                <!-- telefono -->
                                <text-input type="text" v-model="formPadres.telefono" class="pb-6 w-full lg:w-1/2" label="Teléfono" id="telefono"
                                    :error="errors.telefono"" />
                                <!-- país -->
                                <select-input v-model="formPadres.paise_id" class="pb-6 w-full lg:w-1/2 lg:pr-4" label="Pais"
                                    id="pais" :error="errors.paise_id">
                                    <option :value="null" />
                                    <option v-for="paise in paises" :key="paise.id" :value="paise.id">
                                        {{ paise.nombre }}
                                    </option>
                                </select-input>
                                <!-- ciudad -->
                                <select-input class="pb-6 w-full lg:w-1/2" is-mandatory label="Ciudad"
                                    v-model="formPadres.ciudade_id" id="ciudad" :error="errors.ciudade_id">
                                    <option :value="null" />
                                    <option v-for="ciudade in ciudades" :key="ciudade.id" :value="ciudade.id">
                                        {{ ciudade.nombre }}
                                    </option>
                                </select-input>
                                <!-- dirección -->
                                <text-area id="direccion" v-model="formPadres.direccion" class="pb-6 w-full lg:w-1/2 lg:pr-4" label="Dirección"
                                    :error="errors.direccion">
                                </text-area>  
                                <!-- parentesco -->
                                <select-input v-model="formPadres.parentesco" class="pb-6 w-full lg:w-1/2" label="Parentesco"
                                    id="parentesco" :error="errors.parentesco" is-mandatory>
                                    <option :value="null" />
                                    <option value="Padre/Madre">Padre/Madre</option>
                                    <option value="Tio/Tia">Tio/Tia</option>
                                    <option value="Tutor">Tutor</option>
                                    <option value="Encargado">Encargado</option>
                                    <option value="Otro">Otro</option>
                                </select-input> 
                                <!-- observación pradres -->
                                <text-area id="observacion" v-model="formPadres.observacion" class="pb-6 w-full" label="Observación"
                                    :error="errors.observacion">
                                </text-area>       
                            </div>
                            <div class="py-4 border-t-2 flex-1 flex items-center justify-center gap-2">
                                <button type="submit"
                                    class="w-28 h-8 text-xs font-medium rounded-2xl text-white bg-sky-700 hover:bg-sky-600">
                                    Guardar
                                </button>
                                <button @click="mostrarModalNuevoPadre = !mostrarModalNuevoPadre"
                                    type="button" class="w-28 h-8 text-xs font-medium rounded-2xl text-white bg-gray-600 hover:bg-gray-500">
                                    Cancelar
                                </button>
                            </div>
                        </form>
                    </div>
                </Modal>
            </div>
        </AppLayout>
    </div>
</template>