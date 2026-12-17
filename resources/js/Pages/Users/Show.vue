<script setup>
import { Link, Head } from "@inertiajs/vue3";
import { watch, ref } from "vue";
import { slugify } from '@/Utils/Helpers';
import { useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import TextInput from '@/Components/TextInput.vue';
import SelectInput from "@/Components/SelectInput.vue";
import Icon from '@/Components/Icon.vue';
import TextArea from '@/Components/TextArea.vue';
import LoadingButton from '@/Components/LoadingButton.vue';
import Modal from "@/Components/Modal.vue";
import TextDateInput from "@/Components/TextDateInput.vue";

const props = defineProps({
    roles: {
        type: Array,
        default: () => []
    },
    ciudades: Array,
    paises: Array,
    user: Array,
    errors: Object,
});

const form = useForm({
    // usuario
    _method: "PUT",
    id: props.user.id,
    username: props.user.username,
    slug: props.user.slug,
    password: "",
    password_confirmation: "",
    estado: props.user.estado,

    // rol
    role: props.user.role?.id || "",

    // persona
    nombre: props.user.persona?.nombre || "",
    apellido: props.user.persona?.apellido || "",
    sexo: props.user.persona?.sexo || "",
    tipo_documento: props.user.persona?.tipo_documento || "",
    numero_documento: props.user.persona?.numero_documento || "",
    fecha_nacimiento: props.user.persona?.fecha_nacimiento || "",
    correo: props.user.persona?.correo || "",
    telefono: props.user.persona?.telefono || "",
    direccion: props.user.persona?.direccion || "",
    ciudade_id: props.user.persona?.ciudade_id || "",

    // Datos específicos del perfil (Protegidos con ? para evitar errores si es null)
    // Administrador
    fecha_contratacion_adm: props.user.perfil?.fecha_contratacion || null,
    observacion_adm: props.user.perfil?.observacion || null,

    // Profesor
    fecha_contrat_prof: props.user.perfil?.fecha_contratacion || null,
    formacion_academica: props.user.perfil?.formacion_academica || null,
    especialidad: props.user.perfil?.especialidad || null,
    observacion_prof: props.user.perfil?.observacion || null,

    // Padres
    parentesco: props.user.perfil?.parentesco || null,
    observacion_padre: props.user.perfil?.observacion || null,

    // Cajeros
    fecha_contratacion_caj: props.user.perfil?.fecha_contratacion || null,
    turno: props.user.perfil?.turno || null,
    observacion_caj: props.user.perfil?.observacion || null,

    persona_id: props.user.persona?.id || "",
});

const showConfirmModal = ref(false);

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
        fecha_contratacion_caj = "";
        turno = "";
        observacion_caj = "";
    }
}

watch(() => form.username, (nuevoUsername) => {
    if (nuevoUsername) {
        const slugBase = slugify(nuevoUsername);

        // Genera un número aleatorio de 4 dígitos (entre 1000 y 9999)
        const randomNum = Math.floor(1000 + Math.random() * 9000);
        form.slug = `${slugBase}-${randomNum}`;

    } else {
        form.slug = "";
    }
});

const update = () => {
    // Usamos .put() porque es una actualización (y pasamos el ID correcto)
    form.put(route("users.update", form.id), {
        preserveScroll: true,
        onSuccess: () => {
            // Opcional: acciones al actualizar con éxito
        },
        onError: (errors) => {
            console.log("Errores de validación:", errors);
        }
    });
};

const deleteUser = () => {
    form.delete(route("users.destroy", form.id), {
        preserveScroll: true,
        onSuccess: () => {
            showConfirmModal.value = false
        }
    });
};

</script>
<template>
    <div>
        <AppLayout>

            <Head :title="`${user.username}`" />

            <template #header>
                <h2 class="font-semibold text-white text-lg leading-tight flex items-center">
                    <Link :href="route('users.index')" class="hover:text-rose-200 mr-2">Usuarios </Link>
                    <icon name="cheveron-right" class="block w-4 h-4 fill-white mr-2" />
                    <Link class="hover:text-rose-200 capitalize">
                        {{ user.username }}
                    </Link>
                </h2>
            </template>
            <!-- tabla -->
            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full">
                <div class="px-6 bg-white overflow-hidden shadow-xl lg:px-8 sm:rounded-lg">
                    <form @submit.prevent="update" class="w-full">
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
                                    <label :for="role.nombre" class="text-gray-500 capitalize">{{ role.nombre }}</label>
                                </div>
                                <div v-if="errors.role" class="text-sm text-red-500">{{ errors.role }}</div>
                            </div>
                        </div>
                        <!-- información personal -->
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">Información Personal</h3>
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-2">
                                <!-- número documento -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6"
                                    label="Número Documento" v-model="form.numero_documento" id="numero_documento"
                                    is-mandatory :error="errors.numero_documento"" />
                                <!-- tipo documento -->
                                <select-input class="pb-8 w-full lg:w-1/2" label="Tipo Documento" is-mandatory
                                    v-model="form.tipo_documento" id="tipo_documento"
                                    :error="errors.tipo_documento">
                                    <option value="" disabled />
                                    <option value="cedula">Cédula</option>
                                    <option value="pasaporte">Pasaporte</option>
                                    <option value="otro">Otro</option>
                                </select-input>
                                <!-- nombre -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Nombre"
                                    v-model="form.nombre" id="nombre" is-mandatory :error="errors.nombre"" />
                                <!-- apellido -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Apellido"
                                    v-model="form.apellido" id="apellido" is-mandatory :error="errors.apellido"" />
                                <!-- sexo -->
                                <select-input class=" pb-8 w-full lg:w-1/2 lg:pr-6" label="Sexo" is-mandatory
                                    v-model="form.sexo" id="sexo" :error="errors.sexo">
                                    <option :value="null" />
                                    <option value="F">Femenino</option>
                                    <option value="M">Masculino</option>
                                </select-input>                      
                                <!-- fecha de nacimiento -->
                                <text-date-input class=" pb-8 w-full lg:w-1/2" label="Fecha Nacimiento"
                                        v-model="form.fecha_nacimiento" is-mandatory id="fecha_nacimiento"
                                        :error="errors.fecha_nacimiento"" />
                                <!-- correo -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Correo"
                                        v-model="form.correo" id="correo" :error="errors.correo"" />
                                <!-- telefono -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Teléfono"
                                        v-model="form.telefono" id="telefono" :error="errors.telefono"" />
                                <!-- país -->
                                <select-input class=" pb-8 w-full lg:w-1/2 lg:pr-6" label="Pais"
                                        v-model="form.paise_id" id="pais" :error="errors.paise_id">
                                        <option :value="null" />
                                        <option v-for="paise in paises" :key="paise.id" :value="paise.id">
                                            {{ paise.nombre }}
                                        </option>
                                        </select-input>
                                        <!-- ciudad -->
                                        <select-input class="pb-8 w-full lg:w-1/2" label="Ciudad"
                                            v-model="form.ciudade_id" id="ciudad" :error="errors.ciudade_id">
                                            <option :value="null" />
                                            <option v-for="ciudade in ciudades" :key="ciudade.id" :value="ciudade.id">
                                                {{ ciudade.nombre }}
                                            </option>
                                        </select-input>
                                        <!-- dirección -->
                                        <text-area id="direccion" class="pb-8 w-full" label="Dirección"
                                            v-model="form.direccion" :error="errors.direccion">
                                        </text-area>
                            </div>
                        </div>
                        <!-- datos según rol -->
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                Datos Según Rol
                            </h3>
                            <!-- administrador -->
                            <div v-if="form.role === 1" class="w-full flex flex-wrap -mb-8 -mr-6 pt-2">
                                <!-- fecha contratación -->
                                <text-date-input class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Fecha Contratación"
                                    v-model="form.fecha_contratacion_adm" id="fecha_contratacion_adm"
                                    :error="errors.fecha_contratacion_adm"" />
                                <!-- observación adm -->
                                <text-area id="observacion_adm" class="pb-8 w-full lg:w-1/2" label="Observación"
                                    v-model="form.observacion_adm" :error="errors.observacion_adm">
                                    </text-area>
                            </div>
                            <!-- profesor -->
                            <div v-if="form.role === 2" class="w-full flex flex-wrap -mb-8 -mr-6 pt-2">
                                <!-- fecha_contratación -->
                                <text-date-input class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Fecha Contratación"
                                    v-model="form.fecha_contrat_prof" id="fecha_contrat_prof"
                                    :error="errors.fecha_contrat_prof"" />
                                    <!-- formación académica -->
                                <text-area id=" formacion_academica" class="pb-8 w-full lg:w-1/2"
                                    label="Formación Académica" v-model="form.formacion_academica"
                                    :error="errors.formacion_academica" is-mandatory>
                                    </text-area>
                                    <!-- especialidad -->
                                    <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Especialidad"
                                        v-model="form.especialidad" id="especialidad" :error="errors.especialidad"" is-mandatory />
                                <!-- observación profesor -->
                                <text-area id=" observacion_prof" class="pb-8 w-full lg:w-1/2" label="Observación"
                                        v-model="form.observacion_prof" :error="errors.observacion_prof">
                                        </text-area>
                            </div>
                            <!-- padres -->
                            <div v-if="form.role === 3" class="w-full flex flex-wrap -mb-8 -mr-6 pt-2">
                                <!-- parentesco -->
                                <select-input class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Parentesco"
                                    v-model="form.parentesco" id="parentesco" :error="errors.parentesco" is-mandatory>
                                    <option :value="null" />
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
                                <text-date-input class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Fecha Contratación"
                                    v-model="form.fecha_contratacion_caj" id="fecha_contratacion_caj"
                                    :error="errors.fecha_contratacion_caj" " />
                                <!-- turno -->
                                <select-input class="pb-8 w-full lg:w-1/2" label="Turno" v-model="form.turno"
                                    id="turno" :error="errors.turno" is-mandatory>
                                    <option :value="null" />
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
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-2">
                                <!-- nombre de Usuario -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Nombre de Usuario"
                                    v-model="form.username" id="username" is-mandatory :error="errors.username"" />
                                <!-- contraseña -->
                                <text-input type="password" class="pb-8 w-full lg:w-1/2" label="Contraseña"
                                    v-model="form.password" id="password" placeholder="solo si desea cambiar la contraseña.." :error="errors.password"" />
                                <!-- confirmar contraseña -->
                                <text-input type="password" class="pb-8 w-full lg:w-1/2 lg:pr-6"
                                    label="Confirmar Contraseña" placeholder="confirmar la contraseña nueva" v-model="form.password_confirmation"
                                    id="password_confirmation" :error="errors.password_confirmation"" />
                                <!-- estado -->
                                <select-input class="pb-8 w-full lg:w-1/2" label="Estado" v-model="form.estado"
                                    id="estado" :error="errors.estado">
                                    <option :value="null" />
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                    <option value="suspendido">Suspendido</option>
                                    </select-input>
                                    <!-- slug -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Slug" v-model="form.slug" id="slug"
                                        is-mandatory :disabled="true" :error="errors.username"" />
                            </div>
                        </div>
                        <div class=" py-4 border-t-2 mt-2 flex items-center px-8 bg-gray-50">
                                        <loading-button type="submit" :loading="form.processing"
                                            class="ml-auto mr-2 bg-sky-700 hover:bg-sky-600">
                                            <!--  <Icon name="edit" class="block w-3 h-3 fill-white mr-2" /> -->
                                            Actualizar
                                        </loading-button>
                                        <loading-button @click="showConfirmModal = !showConfirmModal" type="button"
                                            :loading="form.processing" class="bg-red-600 hover:bg-red-500">
                                            <!--  <Icon name="trash" class="block w-3 h-3 fill-white mr-2" /> -->
                                            Eliminar
                                        </loading-button>
                            </div>
                    </form>
                </div>
                <Modal :show="showConfirmModal" maxWidth="sm">
                    <div class="h-44 p-2 flex flex-col items-center justify-center">
                        <div
                            class="w-14 h-14 inline-flex justify-center items-center rounded-full shrink-0 bg-caja-cerrar-gradiente shadow">
                            <Icon name="pregunta" class="w-8 h-auto fill-white" />
                        </div>
                        <div class="text-center text-sm pt-1">
                            <p>¿Desea eliminar el usuario
                                '{{ user.username }}'?
                            </p>
                            <div class="pt-1 text-xs text-gray-600">Esta acción ya no se puede deshacer</div>
                        </div>
                        <div class="flex-1 flex items-center justify-center gap-2">
                            <button @click="deleteUser" type="button"
                                class="w-16 h-8 rounded-2xl text-white bg-sky-700 hover:bg-sky-600">
                                Sí
                            </button>
                            <button @click="showConfirmModal = !showConfirmModal" type="button"
                                class="w-16 h-8 rounded-2xl text-white bg-red-600 hover:bg-red-500">
                                NO
                            </button>
                        </div>
                    </div>
                </Modal>
            </div>
        </AppLayout>
    </div>
</template>