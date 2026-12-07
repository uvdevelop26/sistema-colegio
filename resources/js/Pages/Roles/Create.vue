<script setup>
import { Link, Head } from "@inertiajs/vue3";
import { slugify } from '@/Utils/Helpers';
import { watch } from "vue";
import { useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import TextInput from '@/Components/TextInput.vue';
import Icon from '@/Components/Icon.vue';
import TextArea from '@/Components/TextArea.vue';
import LoadingButton from '@/Components/LoadingButton.vue';
import SelectInput from "@/Components/SelectInput.vue";

const props = defineProps({
    errors: Object,
});

const form = useForm({
    nombre: "",
    descripcion: "",
    estado: "",
    slug: ""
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

const submit = () => {
    form.post(route("roles.store"), {
        preserveScroll: true,
    });
};

</script>
<template>
    <div>
        <AppLayout title="Roles">

            <Head title="Roles" />

            <template #header>
                <h2 class="font-semibold text-white text-lg leading-tight flex items-center">
                    <Link :href="route('roles.index')" class="hover:text-rose-200 mr-2">Roles </Link>
                    <icon name="cheveron-right" class="block w-4 h-4 fill-white mr-2" />
                    <Link class="hover:text-rose-200 capitalize">
                        Crear Rol
                    </Link>
                </h2>
            </template>

            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="px-6 lg:px-8 w-full">
                        <h3 class="py-3 border-b-2 text-gray-600 font-semibold">Información del Rol</h3>
                        <form @submit.prevent="submit">
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- nombre -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Nombre"
                                    v-model="form.nombre" id="nombre" is-mandatory :error="errors.nombre"" />
                                <!-- descripción -->
                                <text-area id="descripcion" class="pb-8 w-full lg:w-1/2" label="Descripción"
                                    v-model="form.descripcion" :error="errors.descripcion" placeholder="ejemplo: este rol tiene permisos de administrador.">
                                </text-area>
                                <!-- estado -->
                                <select-input class="pb-8 w-full lg:w-1/2 lg:pr-6" is-mandatory label="Estado" v-model="form.estado"
                                    id="estado" :error="errors.estado">
                                    <option :value="null" />
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                </select-input>
                                <!-- slug -->
                                <text-input type="text" class="pb-8 w-full text-xs lg:w-1/2" label="Slug"
                                    v-model="form.slug" id="slug" is-mandatory :disabled="true" :error="errors.slug"" />
                            </div>
                            <div class="border-t-2 py-4 mt-2 flex items-center bg-gray-50">
                                <loading-button :loading="form.processing" class="ml-auto bg-sky-700 hover:bg-sky-600"
                                    type="submit">
                                    Guardar
                                </loading-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </AppLayout>
    </div>
</template>