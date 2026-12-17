<script setup>
import { Link, Head } from "@inertiajs/vue3";
import { slugify } from '@/Utils/Helpers';
import { watch, ref, computed } from "vue";
import { useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import TextInput from '@/Components/TextInput.vue';
import SelectInput from "@/Components/SelectInput.vue";
import Icon from '@/Components/Icon.vue';
import TextArea from '@/Components/TextArea.vue';
import LoadingButton from '@/Components/LoadingButton.vue';
import TextDateInput from "@/Components/TextDateInput.vue";

const props = defineProps({
    roles: {
        type: Array,
        default: () => []
    },
    ciudades: {
        type: Array,
        default: () => []
    },
    paises: {
        type: Array,
        default: () => []
    },
    personas: {
        type: Array,
        default: () => []
    },
    errors: Object,
});

const form = useForm({
    //rol
    role: 1,
    //persona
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
    //usuario
    username: "",
    slug: "",
    password: "",
    password_confirmation: "",
    estado: "",
    //administrador
    fecha_contratacion_adm: "",
    observacion_adm: "",
    //profesor
    fecha_contrat_prof: "",
    formacion_academica: "",
    especialidad: "",
    observacion_prof: "",
    //padres
    parentesco: "",
    observacion_padre: "",
    //cajeros
    fecha_contratacion_caj: "",
    turno: "",
    observacion_caj: "",
    //persona_id
    persona_id: "",
});

//VARIABLES BUSQUEDA DE PERSONAS
const disablePersonaCampos = ref(true);
const habilitaCampoCI = ref(false);
const mostrarSugerenciaPersonas = ref(false);

const terminoBusqueda = computed(() => form.numero_documento.trim().toLowerCase());

const mostrarMenuSugerencias = computed(() => {
    return mostrarSugerenciaPersonas.value && terminoBusqueda.value.length > 0;
});

const opcionesBusqueda = computed(() =>
    props.personas.map((persona) => ({
        id: persona.id,
        numeroDocumento: `${persona.numero_documento ?? ''}`,
        tipoDocumento: persona.tipo_documento,
        nombre: `${persona.nombre ?? ''}`.trim(),
        apellido: `${persona.apellido ?? ''}`.trim(),
        sexo: persona.sexo,
        fechaNacimiento: persona.fecha_nacimiento,
        correo: `${persona.correo ?? ''}`.trim(),
        telefono: `${persona.telefono ?? ''}`.trim(),
        ciudad: persona.ciudade_id,
        direccion: `${persona.direccion ?? ''}`.trim(),
    }))
);

const sugerenciasPersonas = computed(() => {
    const termino = form.numero_documento.trim().toLowerCase();

    if (!termino || !mostrarSugerenciaPersonas.value) {
        return [];
    }

    return opcionesBusqueda.value
        .filter((item) =>
            item.numeroDocumento.toLowerCase().includes(termino) ||
            item.nombre.toLowerCase().includes(termino)
        )
        .slice(0, 6);
});

//FUNCIONES BUSQUEDA
const seleccionarSugerenciaPersonas = (item) => {

    //mostramos la búsqueda en la pantalla
    form.numero_documento = item.numeroDocumento || item.nombre;
    form.tipo_documento = item.tipoDocumento;
    form.nombre = item.nombre;
    form.apellido = item.apellido;
    form.sexo = item.sexo;
    form.fecha_nacimiento = item.fechaNacimiento;
    form.correo = item.correo;
    form.telefono = item.telefono;
    form.ciudade_id = item.ciudad;
    form.direccion = item.direccion;

    //ocultamos las sugerencias
    mostrarSugerenciaPersonas.value = false;

    //deshabilitamos el campo
    habilitaCampoCI.value = true;
};

//limpiar campos
const limpiarCampo = () => {
    //limpiamos los campos de personas
    form.numero_documento = "";
    form.tipo_documento = "";
    form.nombre = "";
    form.apellido = "";
    form.sexo = "";
    form.fecha_nacimiento = "";
    form.correo = "";
    form.telefono = "";
    form.ciudade_id = "";
    form.direccion = "";

    //habilitamos el campo CI nuevamente
    habilitaCampoCI.value = false;

    //deshabilitamos campos personas
    disablePersonaCampos.value = true;
}

const activarNuevaPersona = () => {
    // Oculta el desplegable y habilita los campos de nueva persona
    mostrarSugerenciaPersonas.value = false;
    disablePersonaCampos.value = false;

    //desactiva el campo de CI
    habilitaCampoCI.value = true;

    //limpia campos nuevamente
  //  form.numero_documento = "";
    form.nombre = "";
    form.apellido = "";
    form.sexo = "";
    form.fecha_nacimiento = "";
    form.correo = "";
    form.telefono = "";
    form.ciudade_id = "";
    form.direccion = "";
};

//FUNCIÓN ESTILOS
const changeRoleState = (id) => {
    if (id === 1) {
        // administrador 
        form.fecha_contratacion_adm = "";
        form.observacion_adm = "";
    } else if (id === 2) {
        // profesor 
        form.fecha_contrat_prof = "";
        form.formacion_academica = "";
        form.especialidad = "";
        form.observacion_prof = "";
    } else if (id === 3) {
        //padre
        form.parentesco = "";
        form.observacion_padre = "";
    } else if (id === 4) {
        //cajero
        form.fecha_contratacion_caj = "";
        form.turno = "";
        form.observacion_caj = "";
    }
}

//FUNCIONES FORMULARIO
watch(() => form.username, (nuevoUsername) => {
    if (nuevoUsername) {
        const slugBase = slugify(nuevoUsername);

        const randomNum = Math.floor(1000 + Math.random() * 9000);
        form.slug = `${slugBase}-${randomNum}`;

    } else {
        form.slug = "";
    }
});

const submit = () => {
    form.post(route("users.store"), {
        preserveScroll: true,
    });
};

</script>
<template>
    <div>
        <AppLayout title="Crear Usuario">

            <Head title="Crear Usuario" />

            <template #header>
                <h2 class="font-semibold text-white text-lg leading-tight flex items-center">
                    <Link :href="route('users.index')" class="hover:text-rose-200 mr-2">Usuarios</Link>
                    <icon name="cheveron-right" class="block w-4 h-4 fill-white mr-2" />
                    <Link class="hover:text-rose-200 capitalize">
                        Crear Usuario
                    </Link>
                </h2>
            </template>
            <!-- formulatrio -->
            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full">
                <div class="px-6 bg-white overflow-hidden shadow-xl lg:px-8 sm:rounded-lg">
                    <form @submit.prevent="submit" class="w-full">
                        <!-- selecciona rol -->
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                Rol del Usuario
                            </h3>
                            <div class="w-full pt-2 flex flex-col gap-2">
                                <div class="flex items-center gap-1" v-for="role in roles" :key="role.id">
                                    <input type="radio" v-model="form.role" @input="changeRoleState(role.id)"
                                        class="accent-indigo-600 text-indigo-600 focus:ring-indigo-500 cursor-pointer"
                                        :id="role.nombre" name="role" :value="role.id" />
                                    <label :for="role.nombre" class="text-gray-600 text-sm capitalize">
                                        {{ role.nombre }}
                                    </label>
                                </div>
                                <div v-if="errors.role" class="text-sm text-red-500">{{ errors.role }}</div>
                            </div>
                        </div>
                        <!-- información personal -->
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">Información Personal</h3>
                            <!--  <div v-if="sugerenciasPersonas.length == 0 && form.numero_documento" class="bg-gray-200 h-8 px-6 w-full flex items-center border-l-2 border-gray-600">
                                <button type="button"
                                    @click="habilitarCamposNuevaPersona"
                                    class="text-xs underline text-sky-700 hover:text-indigo-500">
                                    Añadir nueva persona
                                </button>
                            </div> -->
                            <div class="w-full -mb-8 -mr-6 pt-2 flex flex-wrap">
                                <!-- número documento -->
                                <div class="pb-8 w-full lg:w-1/2 lg:pr-6">
                                    <!-- Etiqueta -->
                                    <label for="numero_documento" class="block text-gray-600 text-sm">
                                        Número Documento <span class="text-red-500 font-bold">(*)</span>
                                    </label>
                                    <!-- input y boton -->
                                    <div class="relative">
                                        <input ref="input" type="text" name="numero_documento"
                                            v-model="form.numero_documento" @input="mostrarSugerenciaPersonas = true"
                                            :disabled="habilitaCampoCI" placeholder="escribe CI sin puntos.."
                                            id="numero_documento" autocomplete="off"
                                            @focus="mostrarSugerenciaPersonas = true"
                                            :class="{ 'bg-gray-200': habilitaCampoCI }"
                                            class="border-gray-300 w-full pr-10 focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic">
                                        <!-- botón cerrar -->
                                        <button type="button" v-if="habilitaCampoCI" @click.prevent="limpiarCampo"
                                            class="w-6 h-6 flex items-center justify-center bg-gray-300 hover:bg-gray-400 rounded-full absolute right-2 top-1/2 -translate-y-1/2">
                                            <Icon name="cerrar" class="w-3 h-3 fill-white" />
                                        </button>
                                        <!-- lista de sugerencias -->
                                        <div v-if="mostrarMenuSugerencias"
                                            class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-md shadow-lg max-h-60 overflow-y-auto divide-y divide-gray-100">
                                            <!-- Cuando SÍ hay coincidencias -->
                                            <ul v-if="sugerenciasPersonas.length > 0" class="divide-y divide-gray-100">
                                                <li v-for="item in sugerenciasPersonas" :key="item.id"
                                                    @mousedown.prevent="seleccionarSugerenciaPersonas(item)"
                                                    class="px-3 py-2 cursor-pointer hover:bg-sky-50 flex items-center justify-between text-sm">
                                                    <div>
                                                        <p class="font-medium text-gray-800">
                                                            {{ `${item.nombre ?? ''} ${item.apellido ?? ''}`.trim() ||
                                                            'Sin nombre'
                                                            }}
                                                        </p>
                                                        <p class="text-xs text-gray-500">{{ item.numeroDocumento }}</p>
                                                    </div>
                                                    <span class="text-xs text-sky-600 font-medium">Seleccionar</span>
                                                </li>
                                            </ul>

                                            <!-- Cuando NO hay coincidencias -->
                                            <div v-else class="p-2">
                                                <p class="px-2 py-1.5 text-xs text-gray-500">
                                                    No se encontraron personas con "<span
                                                        class="font-medium text-gray-700">{{
                                                        form.numero_documento }}</span>".
                                                </p>
                                                <button type="button" @mousedown.prevent="activarNuevaPersona"
                                                    class="w-full mt-1 px-3 py-2 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-700 text-sm font-medium flex items-center justify-between transition-colors">
                                                    <span>+ Agregar nueva persona</span>
                                                    <span class="text-xs">Habilitar campos</span>
                                                </button>
                                            </div>
                                        </div>
                                        <!-- <ul v-if="sugerenciasPersonas.length > 0"
                                            class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-md shadow-lg max-h-60 overflow-y-auto divide-y divide-gray-100">
                                            <li v-for="item in sugerenciasPersonas" :key="item.id"
                                                @mousedown.prevent="seleccionarSugerenciaPersonas(item)"
                                                class="px-3 py-2 cursor-pointer hover:bg-sky-50 flex items-center justify-between text-sm">
                                                <div>
                                                    <p class="font-medium text-gray-800">
                                                        {{ `${item.nombre} ${item.apellido}` || 'Sin nombre' }}
                                                    </p>
                                                    <p class="text-xs text-gray-500">{{ item.numeroDocumento }}</p>
                                                </div>
                                                <span class="text-xs text-sky-600 font-medium">Seleccionar</span>
                                            </li>
                                        </ul> -->
                                    </div>
                                    <div v-if="errors.numero_documento" class="text-sm text-red-500">{{
                                        errors.numero_documento }}
                                    </div>
                                </div>
                                <!-- tipo documento -->
                                <select-input class="pb-8 w-full lg:w-1/2" :disabled="disablePersonaCampos" label="Tipo Documento" is-mandatory
                                    v-model="form.tipo_documento" id="tipo_documento" :error="errors.tipo_documento">
                                    <option value="" disabled />
                                    <option value="cedula">Cédula</option>
                                    <option value="pasaporte">Pasaporte</option>
                                    <option value="otro">Otro</option>
                                </select-input>
                                <!-- nombre -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Nombre"
                                    v-model="form.nombre" id="nombre" is-mandatory :disabled="disablePersonaCampos"
                                    :error="errors.nombre"" />
                                <!-- apellido -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Apellido"
                                    v-model="form.apellido" id="apellido" is-mandatory :disabled="disablePersonaCampos"
                                    :error="errors.apellido"" />
                                <!-- sexo -->
                                <select-input class=" pb-8 w-full lg:w-1/2 lg:pr-6" label="Sexo" is-mandatory
                                    v-model="form.sexo" :disabled="disablePersonaCampos" id="sexo" :error="errors.sexo">
                                    <option value="" disabled />
                                    <option value="F">Femenino</option>
                                    <option value="M">Masculino</option>
                                    </select-input>
                                    <!-- fecha de nacimiento -->
                                    <text-date-input class="pb-8 w-full lg:w-1/2" label="Fecha Nacimiento"
                                        v-model="form.fecha_nacimiento" is-mandatory :disabled="disablePersonaCampos"
                                        id="fecha_nacimiento" :error="errors.fecha_nacimiento" />
                                <!-- correo -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Correo"
                                        v-model="form.correo" :disabled="disablePersonaCampos" id="correo"
                                        placeholder="ejemplo@ejemplo.com" :error="errors.correo"" />
                                <!-- telefono -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Teléfono"
                                        v-model="form.telefono" is-mandatory :disabled="disablePersonaCampos"
                                        id="telefono" :error="errors.telefono"" />
                                <!-- país -->
                                <select-input class=" pb-8 w-full lg:w-1/2 lg:pr-6" label="Pais"
                                        v-model="form.paise_id" id="pais" :disabled="disablePersonaCampos"
                                        :error="errors.paise_id">
                                        <option value="" disabled />
                                        <option v-for="paise in paises" :key="paise.id" :value="paise.id">
                                            {{ paise.nombre }}
                                        </option>
                                        </select-input>
                                        <!-- ciudad -->
                                        <select-input class="pb-8 w-full lg:w-1/2" label="Ciudad" is-mandatory
                                            v-model="form.ciudade_id" id="ciudad" :disabled="disablePersonaCampos"
                                            :error="errors.ciudade_id">
                                            <option value="" disabled />
                                            <option v-for="ciudade in ciudades" :key="ciudade.id" :value="ciudade.id">
                                                {{ ciudade.nombre }}
                                            </option>
                                        </select-input>
                                        <!-- dirección -->
                                        <text-area id="direccion" class="pb-8 w-full" :disabled="disablePersonaCampos"
                                            label="Dirección" placeholder="Ejemplo: Calle 123, San Rafael"
                                            v-model="form.direccion" :error="errors.direccion">
                                        </text-area>
                            </div>
                        </div>
                        <!-- datos según rol -->
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold"> Datos Según Rol</h3>
                            <!-- administrador -->
                            <div v-if="form.role === 1" class="-mb-8 -mr-6 pt-2 w-full flex flex-wrap">
                                <!-- fecha contratación -->
                                <text-date-input class="pb-8 pr-6 w-full lg:w-1/2" label="Fecha Contratación"
                                    v-model="form.fecha_contratacion_adm" id="fecha_contratacion_adm"
                                    :error="errors.fecha_contratacion_adm"" />
                                <!-- observación adm -->
                                <text-area id=" observacion_adm" class="pb-8 w-full lg:w-1/2" label="Observación"
                                    v-model="form.observacion_adm" :error="errors.observacion_adm">
                                    </text-area>
                            </div>
                            <!-- profesor -->
                            <div v-if="form.role === 2" class="w-full flex flex-wrap -mb-8 -mr-6 pt-2">
                                <!-- fecha_contratación -->
                                <text-date-input class="pb-8 pr-6 w-full lg:w-1/2" label="Fecha Contratación"
                                    v-model="form.fecha_contrat_prof" id="fecha_contrat_prof"
                                    :error="errors.fecha_contrat_prof" " />
                                    <!-- formación académica -->
                                <text-area id=" formacion_academica" class="pb-8 w-full lg:w-1/2"
                                    label="Formación Académica" v-model="form.formacion_academica"
                                    placeholder="ejemplo: lic. en ciencias de la educación."
                                    :error="errors.formacion_academica" is-mandatory>
                                    </text-area>
                                    <!-- especialidad -->
                                    <text-input type="text" class="pb-8 pr-6 w-full lg:w-1/2" label="Especialidad"
                                        v-model="form.especialidad" placeholder="ejemplo: matemática" id="especialidad"
                                        :error="errors.especialidad"" is-mandatory />
                                <!-- observación profesor -->
                                <text-area id=" observacion_prof" class="pb-8 w-full lg:w-1/2" label="Observación"
                                        v-model="form.observacion_prof" :error="errors.observacion_prof">
                                        </text-area>
                            </div>
                            <!-- padres -->
                            <div v-if="form.role === 3" class="w-full flex flex-wrap -mb-8 -mr-6 pt-2">
                                <!-- parentesco -->
                                <select-input class="pb-8 pr-6 w-full lg:w-1/2" label="Parentesco"
                                    v-model="form.parentesco" id="parentesco" :error="errors.parentesco" is-mandatory>
                                    <option value="" disabled />
                                    <option value="Padre/Madre">Padre/Madre</option>
                                    <option value="Tio/Tia">Tio/Tia</option>
                                    <option value="Tutor">Tutor</option>
                                    <option value="Encargado">Encargado</option>
                                    <option value="Otro">Otro</option>
                                </select-input>
                                <!-- observación pradres -->
                                <text-area id="observacion_padre" class="pb-8 w-full lg:w-1/2" label="Observación"
                                    v-model="form.observacion_padre" :error="errors.observacion_padre">
                                </text-area>
                            </div>
                            <!-- cajeros -->
                            <div v-if="form.role === 4" class="w-full flex flex-wrap -mb-8 -mr-6 pt-2">
                                <!-- fecha contratación -->
                                <text-date-input class="pb-8 pr-6 w-full lg:w-1/2" label="Fecha Contratación"
                                    v-model="form.fecha_contratacion_caj" id="fecha_contratacion_caj"
                                    :error="errors.fecha_contratacion_caj" " />
                                <!-- turno -->
                                <select-input class=" pb-8 w-full lg:w-1/2" label="Turno" v-model="form.turno"
                                    id="turno" :error="errors.turno" is-mandatory>
                                    <option value="" disabled />
                                    <option value="mañana">Mañana</option>
                                    <option value="tarde">Tarde</option>
                                    <option value="noche">Noche</option>
                                    <option value="mixto">Mixto</option>
                                    </select-input>
                                    <!-- observación cajero -->
                                    <text-area id="observacion_caj" class="pb-8 w-full" label="Observación"
                                        v-model="form.observacion_caj" :error="errors.observacion_caj">
                                    </text-area>
                            </div>
                        </div>
                        <!-- datos de usuario -->
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                Datos de Usuario
                            </h3>
                            <div class="-mb-8 -mr-6 pt-2 w-full flex flex-wrap">
                                <!-- nombre de Usuario -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Nombre de Usuario"
                                    v-model="form.username" id="username" placeholder="ejemplo: admin01" is-mandatory
                                    :error="errors.username"" />
                                <!-- contraseña -->
                                <text-input type="password" class="pb-8 w-full lg:w-1/2" label="Contraseña"
                                    v-model="form.password" id="password" is-mandatory :error="errors.password"" />
                                <!-- confirmar contraseña -->
                                <text-input type="password" class="pb-8 w-full lg:w-1/2 lg:pr-6"
                                    label="Confirmar Contraseña" v-model="form.password_confirmation"
                                    id="password_confirm" is-mandatory :error="errors.password_confirmation"" />
                                <!-- estado -->
                                <select-input class=" pb-8 w-full lg:w-1/2" is-mandatory label="Estado"
                                    v-model="form.estado" id="estado" :error="errors.estado">
                                    <option :value="null" />
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                    <option value="suspendido">Suspendido</option>
                                    </select-input>
                                    <!-- slug -->
                                <text-input type="text" class="pb-8 w-full text-xs" label="Slug"
                                    v-model="form.slug" id="slug" is-mandatory :disabled="true" :error="errors.slug"" />
                            </div>
                        </div>
                        <div class="py-4 border-t-2 mt-2 flex items-center bg-gray-50">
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