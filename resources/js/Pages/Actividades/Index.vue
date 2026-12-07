<script setup>
import { ref, computed, watch } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import FullCalendar from '@fullcalendar/vue3';
import Icon from '@/Components/Icon.vue';
import Modal from '@/Components/Modal.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TextInput from '@/Components/TextInput.vue';

import themePlugin from '@fullcalendar/vue3/themes/classic'
import dayGridPlugin from '@fullcalendar/vue3/daygrid'
import interactionPlugin from '@fullcalendar/vue3/interaction'

// Estilos obligatorios
import '@fullcalendar/vue3/skeleton.css'
import '@fullcalendar/vue3/themes/classic/theme.css'
import '@fullcalendar/vue3/themes/classic/palette.css'

const props = defineProps({
    instituciones: {
        type: Array,
        default: () => [],
    },
    actividades: {
        type: Array,
        default: () => [],
    },
    errors: Object
});

//variable nueva actividad modal
const showModalNewAct = ref(false);

// Control del modal
const showModalEvent = ref(false);

const form = useForm({
    fecha: "",
    actividad: "",
    institucione_id: ""
});

// Actividad seleccionada
const formUpdate = useForm({
    _method: "PUT",
    id: "",
    fecha: "",
    actividad: "",
    institucione_id: ""
});

const calendarOptions = computed(() => ({
    plugins: [
        themePlugin,
        dayGridPlugin,
        interactionPlugin,
    ],

    initialView: 'dayGridMonth',
    locale: 'es',

    headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,dayGridWeek,dayGridDay',
    },

    events: props.actividades,

    eventClick: handleEventClick,

    dayMaxEvents: 3,
    moreLinkText: 'más',

    // Personalizar clases de los eventos
    eventClass: 'actividad-evento',
    eventInnerClass: 'actividad-evento-contenido',
    eventTitleClass: 'actividad-evento-titulo',

    editable: false,
}));

const handleEventClick = (info) => {
    const evento = info.event

    formUpdate.id = evento.id;
    formUpdate.actividad = evento.title;
    formUpdate.fecha = evento.startStr;
    formUpdate.institucione_id = evento.extendedProps.institucione_id

    showModalEvent.value = true;
}

const submit = () => {
    form.post(route("actividades.store"), {
        preserveScroll: true,
        onSuccess: () => {
            showModalNewAct.value = false
        }
    });
};

const update = () => {
    // Usamos .put() porque es una actualización (y pasamos el ID correcto)
    formUpdate.put(route("actividades.update", formUpdate.id), {
        preserveScroll: true,
        onSuccess: () => {
            showModalEvent.value = false;
        },
        onError: (errors) => {
            console.log("Errores de validación:", errors);
        }
    });
};

</script>

<template>
    <AppLayout title="Calendario">
        <template #header>
            <h2 class="font-semibold text-white text-lg leading-tight">
                <Link :href="route('actividades.index')" class="hover:text-rose-200">
                    Calendario de Actividades 
                </Link>
            </h2>
        </template>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 h-full w-full overflow-y-auto">
            <div class="flex items-center justify-end mb-6">
                <button type="button" @click="showModalNewAct = !showModalNewAct"
                    class="group relative overflow-hidden inline-flex items-center px-3 py-2 bg-escuela-gradiente rounded-2xl text-white shadow cursor-pointer transition">
                    <!-- Capa blanca transparente en hover -->
                    <span aria-hidden="true"
                        class="pointer-events-none absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity">
                    </span>

                    <icon name="plus" class="relative z-10 block w-3 h-3 fill-white" />
                    <span class="relative z-10 hidden text-xs sm:inline">&nbsp;Agregar</span>
                </button>
            </div>
            <!-- calendario -->
            <div class="bg-white rounded-lg shadow p-4">
                <FullCalendar :options="calendarOptions" />
            </div>
            <!-- Modal nueva actividad -->
            <Modal :show="showModalNewAct" maxWidth="md">
                <div class="px-6">
                    <h3 class="py-3 border-b-2 text-gray-600 font-semibold">Información de la Actividad</h3>
                    <form @submit.prevent="submit">
                        <!-- institución -->
                        <select-input class="w-full pb-6 mt-2" label="Institución / Sede" v-model="form.institucione_id"
                            id="ciudad" is-mandatory :error="errors.institucione_id">
                            <option :value="null" />
                            <option v-for="institucione in instituciones" :key="institucione.id"
                                :value="institucione.id">
                                {{ institucione.nombre }}
                            </option>
                        </select-input>
                        <!-- fecha -->
                        <text-input type="date" class="pb-6 w-full" label="Fecha" v-model="form.fecha" id="fecha"
                            is-mandatory :error="errors.fecha"" />
                        <!-- actividad -->
                        <text-input type="text" class="pb-6 w-full" label="Actividad" v-model="form.actividad"
                            id="actividad" placeholder="ejemplo: justa deportiva" is-mandatory :error="errors.actividad"" />
                        <div class="py-4 border-t-2 flex-1 flex items-center justify-center gap-2">
                            <button type="submit" class="w-28 h-8 text-xs font-semibold rounded-2xl text-white bg-sky-700 hover:bg-sky-600">
                                Guardar
                            </button>
                            <button @click="showModalNewAct = !showModalNewAct" type="button"
                                class="w-28 h-8 text-xs font-semibold rounded-2xl text-white bg-gray-600 hover:bg-gray-500">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </Modal>

            <!-- Modal mostrar detalles -->
            <Modal :show="showModalEvent" maxWidth="md">
                <div class="px-6">
                    <h3 class="py-3 border-b-2 text-gray-600 font-semibold">
                        Información de la Actividad
                    </h3>
                    <form @submit.prevent="update">
                            <!-- institución -->
                            <select-input class="pb-6 mt-2 w-full" label="Institución / Sede" v-model="formUpdate.institucione_id"
                                id="institucione_id" is-mandatory :error="errors.institucione_id">
                                <option :value="null" />
                                <option v-for="institucione in instituciones" :key="institucione.id" :value="institucione.id">
                                    {{ institucione.nombre }}
                                </option>
                            </select-input>
                            <!-- fecha -->
                            <text-input type="date" class="pb-6 w-full" label="Fecha" v-model="formUpdate.fecha" id="fecha"
                                is-mandatory :error="errors.fecha"" />
                            <!-- actividad -->
                            <text-input type="text" class="pb-6 w-full" label="Actividad" v-model="formUpdate.actividad"
                            id="actividad" is-mandatory :error="errors.actividad"" />
                            <div class="py-4 border-t-2 flex-1 flex items-center justify-center gap-2">
                            <button type="submit" class="w-28 h-8 text-xs font-medium rounded-2xl text-white bg-sky-700 hover:bg-sky-600">
                                Actualizar
                            </button>
                            <button @click="showModalEvent = !showModalEvent" type="button"
                                class="w-28 h-8 text-xs font-medium rounded-2xl text-white bg-gray-600 hover:bg-gray-500">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </Modal>
        </div>
    </AppLayout>
</template>

<style scoped>
/* Contenedor principal del evento */
:deep(.actividad-evento) {
    max-width: 100%;
    margin: 2px 3px;
    padding: 0;
    border: none;
    border-radius: 5px;
    background: #e0f2fe;
    overflow: hidden;
    cursor: pointer;
}

/* Contenido interno */
:deep(.actividad-evento-contenido) {
    display: flex;
    align-items: center;
    padding: 4px 6px;
    min-width: 0;
    overflow: hidden;
}

/* Título */
:deep(.actividad-evento-titulo) {
    display: block;
    width: 100%;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
    color: #0369a1;
    font-size: 11px;
    font-weight: 600;
}

/* Enlace de actividades adicionales */
:deep(.fc-more-link) {
    font-size: 11px;
    font-weight: 600;
    color: #2563eb;
}
</style>