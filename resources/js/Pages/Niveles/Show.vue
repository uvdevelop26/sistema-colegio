<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { Link, Head } from "@inertiajs/vue3";
import TextInput from '@/Components/TextInput.vue';
import { watch } from "vue";
import SelectInput from "@/Components/SelectInput.vue";
import Icon from '@/Components/Icon.vue';
import TextArea from '@/Components/TextArea.vue';
import LoadingButton from '@/Components/LoadingButton.vue';
import { useForm } from "@inertiajs/vue3";

const props = defineProps({
    instituciones: Array,
    nivele: Array,
    errors: Object,
});

const form = useForm({
    _method: "PUT",
    id: props.nivele.id,
    nombre: props.nivele.nombre,
    descripcion: props.nivele.descripcion,
    slug: props.nivele.slug,
    institucione_id: props.nivele.institucione_id,
});

const slugify = (text) => {
    return text
        .toString()
        .toLowerCase()
        .normalize('NFD') // Separa las letras de sus acentos
        .replace(/[\u0300-\u036f]/g, '') // Elimina los acentos
        .trim()
        .replace(/\s+/g, '-') // Reemplaza espacios por guiones
        .replace(/[^\w\-]+/g, '') // Remueve caracteres no alfanuméricos
        .replace(/\-\-+/g, '-'); // Reemplaza múltiples guiones por uno solo
};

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
    form.post(route("niveles.update", form), {
        preserveScroll: true,
    });
};

const deleteNivele = () => {
    form.delete(route("niveles.destroy", form.id), {
        preserveScroll: true,
        /* onSuccess: () => {
            showConfirm.value = false
        } */
    });
};

</script>
<template>
    <div>
        <AppLayout title="Niveles">

            <Head title="Niveles" />

            <template #header>
                <h2 class="font-semibold text-white text-lg leading-tight flex items-center">
                    <Link :href="route('niveles.index')" class="hover:text-rose-200 mr-2">Niveles </Link>
                    <icon name="cheveron-right" class="block w-4 h-4 fill-white mr-2" />
                    <Link class="hover:text-rose-200 capitalize">
                        {{ nivele.nombre }}
                    </Link>
                </h2>
            </template>

            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="px-6 lg:px-8 w-full">
                        <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                            Información del Nivel de Enseñanza
                        </h3>
                        <form @submit.prevent="update">
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- institución -->
                                <select-input class=" pb-8 w-full lg:w-1/2 lg:pr-6" label="Institución / Sede"
                                    v-model="form.institucione_id" id="ciudad" is-mandatory
                                    :error="errors.institucione_id">
                                    <option :value="null" />
                                    <option v-for="institucione in instituciones" :key="institucione.id"
                                        :value="institucione.id">
                                        {{ institucione.nombre }}
                                    </option>
                                </select-input>
                                <!-- nombre -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Nombre"
                                    v-model="form.nombre" id="nombre" is-mandatory :error="errors.nombre"" />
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
                                    <Icon name="edit" class="block w-3 h-3 fill-white mr-2" />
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