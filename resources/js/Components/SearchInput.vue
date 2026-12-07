<script setup>
import { onMounted, ref, computed } from 'vue';
import { normalizarTexto } from '@/Utils/Helpers.js';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    modelValue: String,
    id: String,
    label: String,
    name: {
        type: String,
        default: '',
    },
    type: {
        type: String,
        default: 'text',
    },
    placeholder: {
        type: String,
        default: '',
    },
    arrayBusqueda: {
        type: Array,
        default: () => [],
    },
    criteriosBusqueda: {
        type: Array,
        default: () => ['nombre'],
    },
    campoMostrar: {
        type: String,
        default: 'nombre',
    },
});

const emit = defineEmits(['update:modelValue', 'select']);

const input = ref(null);
const seleccionado = ref(false);


// Filtrar resultados según lo que escribe el usuario
const resultadosFiltrados = computed(() => {
    const busqueda = props.modelValue?.trim() ?? '';

    if (!busqueda) return [];

    const textoBusqueda = normalizarTexto(busqueda);

    return props.arrayBusqueda.filter(item => {
        return props.criteriosBusqueda.some(criterio => {
            const valor = item[criterio];

            if (valor === null || valor === undefined) {
                return false;
            }

            return normalizarTexto(String(valor))
                .includes(textoBusqueda);
        });
    });
});

// Mostrar lista únicamente cuando existe texto ingresado
const mostrarLista = computed(() => {
    return (props.modelValue?.trim() ?? '').length > 0
        && !seleccionado.value;
});

// Seleccionar un elemento
const seleccionar = (item) => {
    //muestra botón para limpiar el input
    seleccionado.value = true;

    //emite el valor seleccionado al componente padre
    emit('update:modelValue', item[props.campoMostrar]);
    emit('select', item);
};

//limpiar campo
const limpiarCampo = () => {
    //limpia el input
    emit('update:modelValue', '');

    //oculta el botón de limpiar
    seleccionado.value = false;
};

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });

</script>

<template>
    <div class="relative">
        <label :for="id" class="text-gray-600 text-sm relative">
            <Icon name="search" class="absolute left-2 top-1/2 transform -translate-y-1/2 w-5 h-auto fill-gray-400" />
            <input ref="input" :type="type" :name="name" :disabled="seleccionado" :placeholder="placeholder" :id="id"
                class="border-gray-300 w-full pl-8 focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic"
                :class="{ 'bg-gray-100': seleccionado }" :value="modelValue"
                @input="$emit('update:modelValue', $event.target.value)">
            <button type="button" v-if="seleccionado"
                class="absolute w-5 h-5 bg-gray-300 shrink-0 flex items-center justify-center rounded-full cursor-pointer right-2 top-1/2 transform -translate-y-1/2">
                <Icon name="cerrar" class="fill-gray-400 w-3 h-auto" @click="limpiarCampo" />
            </button>
        </label>
        <template v-if="mostrarLista">
            <ul class="absolute w-full bg-white rounded-md z-50 shadow-md top-full mt-1 max-h-60 overflow-y-auto">
                <li v-for="item in resultadosFiltrados" :key="item.id"
                    class="h-9 px-3 flex items-center hover:bg-gray-200">
                    <button type="button" class="text-left text-gray-600 w-full cursor-pointer"
                        @click="seleccionar(item)">
                        {{ item[campoMostrar] }}
                    </button>
                </li>
            </ul>
        </template>
    </div>
</template>
