<script setup>
import { Link, Head } from "@inertiajs/vue3";
import { watch, ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import { slugify } from '@/Utils/Helpers';
import AppLayout from "@/Layouts/AppLayout.vue";
import TextInput from '@/Components/TextInput.vue';
import Icon from '@/Components/Icon.vue';
import TextArea from '@/Components/TextArea.vue';
import LoadingButton from '@/Components/LoadingButton.vue';
import SelectInput from "@/Components/SelectInput.vue";
import Modal from "@/Components/Modal.vue";

const props = defineProps({
    role: Array,
    errors: Object,
});

const form = useForm({
    _method: "PUT",
    id: props.role.id,
    nombre: props.role.nombre,
    descripcion: props.role.descripcion,
    estado: props.role.estado,
    slug: props.role.slug
});

const showConfirmModal = ref(false);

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
    form.post(route("roles.update", form), {
        preserveScroll: true,
    });
};

/* const deleteRole = () => {
    form.delete(route("roles.destroy", form.id), {
        preserveScroll: true,
        onSuccess: () => {
            showConfirmModal.value = false
        }
    });
}; */

</script>
<template>
    <div>
        <AppLayout>

            <Head :title="`${role.nombre}`" />

            <template #header>
                <h2 class="font-semibold text-white text-lg leading-tight flex items-center">
                    <Link :href="route('roles.index')" class="hover:text-rose-200 mr-2">Roles </Link>
                    <icon name="cheveron-right" class="block w-4 h-4 fill-white mr-2" />
                    <Link class="hover:text-rose-200 capitalize">
                        {{ role.nombre }}
                    </Link>
                </h2>
            </template>

            <div class="max-w-4xl sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="px-6 lg:px-8 w-full">
                        <h3 class="py-3 border-b-2 text-gray-600 font-semibold">Información del Rol</h3>
                        <form @submit.prevent="update">
                            <div class="w-full flex flex-wrap -mb-8 -mr-6 pt-6 rounded-md">
                                <!-- nombre -->
                                <text-input type="text" class="pb-8 w-full lg:w-1/2 lg:pr-6" label="Nombre"
                                    v-model="form.nombre" id="nombre" is-mandatory :error="errors.nombre"" />
                                <!-- descripcion -->
                                <text-area id=" descripcion" class="pb-8 w-full lg:w-1/2" label="Descripción"
                                    v-model="form.descripcion" :error="errors.descripcion">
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
                                <loading-button type="submit" :loading="form.processing"
                                    class="ml-auto mr-2 bg-sky-700 hover:bg-sky-600">
                                    <Icon name="edit" class="block w-3 h-3 fill-white mr-2" />
                                    Actualizar
                                </loading-button>
                               <!--  <loading-button @click="showConfirmModal = !showConfirmModal" type="button" :loading="form.processing"
                                    class="bg-red-600 hover:bg-red-500">
                                    <Icon name="trash" class="block w-3 h-3 fill-white mr-2" />
                                    Eliminar
                                </loading-button> -->
                            </div>
                        </form>
                    </div>
                    <Modal :show="showConfirmModal" maxWidth="sm">
                        <div class="h-32 p-2 flex flex-col">
                            <div class="flex-1 text-center">
                                <p class="text-gray-600">
                                    ¿Está seguro que desea eliminar el rol {{ role.nombre }}?
                                </p>
                                <div class="pt-1 text-xs text-rose-400">Esta acción ya no se puede deshacer</div>
                            </div>
                            <div class="flex-1 flex items-center justify-center gap-2">
                                <button @click="deleteRole" type="button"
                                    class="w-16 h-8 rounded-2xl text-white shadow-md bg-sky-700 hover:bg-sky-600">
                                    Sí
                                </button>
                                <button @click="showConfirmModal = !showConfirmModal" type="button"
                                    class="w-16 h-8 rounded-2xl text-white shadow-md bg-red-600 hover:bg-red-500">
                                    NO
                                </button>
                            </div>
                        </div>
                    </Modal>
                </div>
            </div>
        </AppLayout>
    </div>
</template>