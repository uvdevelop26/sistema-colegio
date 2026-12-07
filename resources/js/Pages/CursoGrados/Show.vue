<script setup>
import { Link, Head } from "@inertiajs/vue3";
import { useForm } from "@inertiajs/vue3";
import { watch } from "vue";
import { slugify } from "@/Utils/Helpers";
import TextInput from '@/Components/TextInput.vue';
import AppLayout from "@/Layouts/AppLayout.vue";
import SelectInput from "@/Components/SelectInput.vue";
import Icon from '@/Components/Icon.vue';
import TextArea from '@/Components/TextArea.vue';
import LoadingButton from '@/Components/LoadingButton.vue';

const props = defineProps({
    profesores: Array,
    niveles: Array,
    cursoGrado: Array,
    errors: Object,
});

const form = useForm({
    _method: "PUT",
    id: props.cursoGrado.id,
    nombre: props.cursoGrado.nombre,
    turno: props.cursoGrado.turno,
    descripcion: props.cursoGrado.descripcion,
    slug: props.cursoGrado.slug,
    nivele_id: props.cursoGrado.nivele_id,
    profesore_id: props.cursoGrado.profesore_id,
});

watch(() => form.nombre, (nuevoNombre) => {
    if (nuevoNombre) {
        const slugBase = slugify(nuevoNombre);

        // Genera un número aleatorio de 4 dígitos (entre 1000 y 9999)
        const randomNum = Math.floor(1000 + Math.random() * 9000);
        form.slug = `${slugBase}-${randomNum}`;

    } else {
        form.slug = "";
    }
});

const update = () => {
    form.post(route("curso_grados.update", form), {
        preserveScroll: true,
    });
};

const deleteNivele = () => {
    form.delete(route("curso_grados.destroy", form.id), {
        preserveScroll: true,
        /* onSuccess: () => {
            showConfirm.value = false
        } */
    });
};



</script>
<template>
    <div>
        <AppLayout title="Cursos - Grados">

            <Head title="Cursos - Grados" />

            <template #header>
                <h2 class="font-semibold text-white text-lg leading-tight flex items-center">
                    <Link :href="route('curso_grados.index')" class="hover:text-rose-200 mr-2">
                        Cursos / Grados
                    </Link>
                    <icon name="cheveron-right" class="block w-4 h-4 fill-white mr-2" />
                    <Link class="hover:text-rose-200 capitalize">
                        {{ cursoGrado.nombre }}
                    </Link>
                </h2>
            </template>

            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="px-6 lg:px-8 w-full">
                        <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                            Información del Grado o Curso
                        </h3>
                        <form @submit.prevent="update">
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- niveles -->
                                <select-input class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Nivel de Estudio"
                                    v-model="form.nivele_id" id="nivele_id" is-mandatory :error="errors.nivele_id">
                                    <option :value="null" />
                                    <option v-for="nivele in niveles" :key="nivele.id" :value="nivele.id">
                                        {{ nivele.nombre }}
                                    </option>
                                </select-input>
                                <!-- nombre -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Nombre"
                                    v-model="form.nombre" id="nombre" is-mandatory :error="errors.nombre"" />
                                <!-- turno -->
                                <select-input class=" pb-8 w-full lg:w-1/2 lg:pr-6" label="Turno" v-model="form.turno"
                                    id="turno" is-mandatory :error="errors.turno">
                                    <option :value="null" />
                                    <option value="Mañana"> Mañana </option>
                                    <option value="Tarde"> Tarde </option>
                                    <option value="Noche"> Noche </option>
                                    <option value="Mixto"> Mixto </option>
                                </select-input>
                                <!-- profesores -->
                                <select-input class="pb-8 w-full lg:w-1/2" label="Profesores"
                                    v-model="form.profesore_id" id="profesore_id" :error="errors.profesore_id">
                                    <option :value="null" />
                                    <option v-for="profesore in profesores" :key="profesore.id"
                                        :value="profesore.id">
                                        {{ profesore.persona.nombre }}
                                        {{ profesore.persona.apellido }}
                                    </option>
                                </select-input>
                                    <!-- descripcion -->
                                <text-area id="descripcion" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Descripción"
                                    v-model="form.descripcion" :error="errors.descripcion">
                                </text-area>
                                <!-- slug -->
                                <text-input type="text" class="pb-8 w-full text-xs lg:w-1/2" label="Slug"
                                    v-model="form.slug" id="slug" is-mandatory :disabled="true" :error="errors.slug"" />              
                            </div>
                            <div class="border-t-2 py-4 mt-2 flex items-center bg-gray-50">
                                <loading-button type="submit" :loading="form.processing"
                                    class="ml-auto mr-2 bg-sky-700 hover:bg-sky-600">
                                    <Icon name="edit" class="block w-4 h-4 fill-white mr-2" />
                                    Actualizar
                                </loading-button>
                                <loading-button @click="deleteNivele" type="button" :loading="form.processing"
                                    class="bg-red-600 hover:bg-red-500">
                                    <Icon name="trash" class="block w-4 h-4 fill-white mr-2" />
                                    Eliminar
                                </loading-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </AppLayout>
    </div>
</template>