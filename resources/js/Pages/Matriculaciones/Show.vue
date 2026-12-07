<script setup>
import { Link, Head } from "@inertiajs/vue3";
import { slugify } from '@/Utils/Helpers';
import { watch, ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import TextInput from '@/Components/TextInput.vue';
import SelectInput from "@/Components/SelectInput.vue";
import Icon from '@/Components/Icon.vue';
import TextArea from '@/Components/TextArea.vue';
import LoadingButton from '@/Components/LoadingButton.vue';

const props = defineProps({
    matriculacione: {
        type: Array,
        default: () => []
    },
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
    errors: Object,
});

const form = useForm({
    _method: "PUT",
    id: props.matriculacione.id,
    anio_lectivo: props.matriculacione.anio_lectivo,
    fecha_matricula: props.matriculacione.fecha_matricula,
    monto_matricula: props.matriculacione.monto_matricula,
    estado_pago: props.matriculacione.estado_pago,
    observacion: props.matriculacione.observacion,
    alumno_id: props.matriculacione.alumno_id,
    padre_id: props.matriculacione.padre_id,
    curso_grado_id: props.matriculacione.curso_grado_id,
});

const showConfirmModal = ref(false);

/* watch(() => form.nombre, (nuevoNombre) => {
    if (nuevoNombre) {
        const slugBase = slugify(nuevoNombre);

        // Genera un número aleatorio de 4 dígitos (entre 1000 y 9999)
        const randomNum = Math.floor(1000 + Math.random() * 9000);
        form.slug = `${slugBase}-${randomNum}`;

    } else {
        form.slug = "";
    }
}); */

const update = () => {
    form.post(route("matriculaciones.update", form), {
        preserveScroll: true,
    });
};

</script>
<template>
    <div>
        <AppLayout>

            <Head title="Matriculaciones" />

            <template #header>
                <h2 class="font-semibold text-white text-lg leading-tight flex items-center">
                    <Link :href="route('matriculaciones.index')" class="hover:text-rose-200 mr-2">Instituciones</Link>
                    <icon name="cheveron-right" class="block w-4 h-4 fill-white mr-2" />
                    <Link class="hover:text-rose-200 capitalize">
                        Nueva Matriculación
                    </Link>
                </h2>
            </template>

            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
                <div class="px-6 bg-white overflow-hidden shadow-xl lg:px-8 sm:rounded-lg">
                    <!--  -->
                    <form @submit.prevent="update">
                        <!-- info del personal -->
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                Información del Alumno
                            </h3>
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- alumno -->
                                <select-input class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Alumno"
                                    v-model="form.alumno_id" id="alumno_id" is-mandatory :error="errors.alumno_id">
                                    <option :value="null" />
                                    <option v-for="alumno in alumnos" :key="alumno.id" :value="alumno.id">
                                        {{ `${alumno.persona.nombre} ${alumno.persona.apellido}` }}
                                    </option>
                                </select-input>
                                <!-- padre -->
                                <select-input class="pb-8 w-full lg:w-1/2" label="Padre / Encargado"
                                    v-model="form.padre_id" id="padre_id" is-mandatory :error="errors.padre_id">
                                    <option :value="null" />
                                    <option v-for="padre in padres" :key="padre.id" :value="padre.id">
                                        {{ `${padre.persona.nombre} ${padre.persona.apellido}` }}
                                    </option>
                                </select-input>
                                <!-- curso - grado -->
                                <select-input class="pb-8 w-full lg:w-1/2" label="Grado - Curso"
                                    v-model="form.curso_grado_id" id="curso_grado_id" is-mandatory
                                    :error="errors.curso_grado_id">
                                    <option :value="null" />
                                    <option v-for="cursoGrado in cursoGrados" :key="cursoGrado.id"
                                        :value="cursoGrado.id">
                                        {{ `${cursoGrado.nombre}` }}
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
                                <text-input type="date" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Fecha"
                                    v-model="form.fecha_matricula" id="fecha_matricula" is-mandatory
                                    :error="errors.fecha_matricula"" />
                                <!-- año lectivo -->
                                <select-input class="pb-8 w-full lg:w-1/2" label="Año Lectivo"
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
                        <div class="w-full py-2">
                            <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                                Información del Pago
                            </h3>
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- monto -->
                                <text-input type="number" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Monto"
                                    v-model="form.monto_matricula" id="monto_matricula" :error="errors.monto_matricula" " />
                                <!-- estado pago -->
                                <select-input class="pb-8 w-full lg:w-1/2" label="Estado pago"
                                    v-model="form.estado_pago" id="estado_pago" is-mandatory
                                    :error="errors.estado_pago">
                                    <option :value="null" />
                                    <option value="pendiente"> Pendiente </option>
                                    <option value="parcial"> Parcial </option>
                                    <option value="pagado"> Pagado </option>
                                    </select-input>
                            </div>
                        </div>
                        <div class="border-t-2 py-4 mt-2 flex items-center bg-gray-50">
                            <loading-button type="submit" :loading="form.processing"
                                class="ml-auto mr-2 bg-sky-700 hover:bg-sky-600">
                                <Icon name="edit" class="block w-4 h-4 fill-white mr-2" />
                                Actualizar
                            </loading-button>
                          <!--   <loading-button @click="deleteRole" type="button" :loading="form.processing"
                                class="bg-red-600 hover:bg-red-500">
                                <Icon name="trash" class="block w-4 h-4 fill-white mr-2" />
                                Eliminar
                            </loading-button> -->
                        </div>
                    </form>
                </div>
            </div>
        </AppLayout>
    </div>
</template>