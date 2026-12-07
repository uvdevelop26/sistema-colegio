<script setup>
import { Link, Head } from "@inertiajs/vue3";
import { slugify } from '@/Utils/Helpers';
import { watch } from "vue";
import { useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import TextInput from '@/Components/TextInput.vue';
import SelectInput from "@/Components/SelectInput.vue";
import Icon from '@/Components/Icon.vue';
import TextArea from '@/Components/TextArea.vue';
import LoadingButton from '@/Components/LoadingButton.vue';

const props = defineProps({
    ciudades: Array,
    paises: Array,
    institucione: Array,
    errors: Object,
});

const form = useForm({
    _method: "PUT",
    id: props.institucione.id,
    nombre: props.institucione.nombre,
    telefono: props.institucione.telefono,
    correo: props.institucione.correo,
    encargado: props.institucione.encargado,
    direccion: props.institucione.direccion,
    slug: props.institucione.slug,
    paise_id: "",
    ciudade_id: props.institucione.ciudade_id,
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
    form.post(route("instituciones.update", form), {
        preserveScroll: true,
    });
};

const deleteInstitucione = () => {
    form.delete(route("instituciones.destroy", form.id), {
        preserveScroll: true,
        /* onSuccess: () => {
            showConfirm.value = false
        } */
    });
};


</script>
<template>
    <div>
        <AppLayout>

            <Head :title="`${institucione.nombre}`" />

            <template #header>
                <h2 class="font-semibold text-white text-lg leading-tight flex items-center">
                    <Link :href="route('instituciones.index')" class="hover:text-rose-200 mr-2">Instituciones </Link>
                    <icon name="cheveron-right" class="block w-4 h-4 fill-white mr-2" />
                    <Link class="hover:text-rose-200 capitalize">
                        {{ institucione.nombre }}
                    </Link>
                </h2>
            </template>

            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="px-6 lg:px-8 w-full">
                        <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                            Información de la Sede / Institución
                        </h3>
                        <form @submit.prevent="update">
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- nombre -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Nombre"
                                    v-model="form.nombre" id="nombre" is-mandatory :error="errors.nombre"" />
                                <!-- telefono -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Teléfono"
                                    v-model="form.telefono" id="telefono" is-mandatory :error="errors.telefono"" />
                                <!-- correo -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Correo"
                                    v-model="form.correo" id="correo" :error="errors.correo"" />
                                <!-- encargado -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2" label="Encargado"
                                    v-model="form.encargado" id="encargado" :error="errors.encargado"" />
                                <!-- pais -->
                                <select-input
                                class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Pais" v-model="form.paise_id" id="pais"
                                    :error="errors.paise_id">
                                    <option :value="null" />
                                    <option v-for="paise in paises" :key="paise.id" :value="paise.id">
                                        {{ paise.nombre }}
                                    </option>
                                </select-input>
                                <!-- ciudad -->
                                <select-input class="pb-8 w-full lg:w-1/2" label="Ciudad"
                                    v-model="form.ciudade_id" id="ciudad" is-mandatory :error="errors.ciudade_id">
                                    <option :value="null" />
                                    <option v-for="ciudade in ciudades" :key="ciudade.id" :value="ciudade.id">
                                            {{ ciudade.nombre }}
                                    </option>
                                </select-input>
                                <!-- direccion -->
                                <text-area id="direccion" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Dirección"
                                    v-model="form.direccion" :error="errors.direccion">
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
                                <loading-button @click="deleteRole" type="button" :loading="form.processing"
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