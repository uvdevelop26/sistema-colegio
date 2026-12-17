<script setup>
import { onMounted, onBeforeUnmount, ref, watch } from 'vue';
import flatpickr from 'flatpickr';
import { Spanish } from 'flatpickr/dist/l10n/es.js';
import 'flatpickr/dist/flatpickr.min.css';

const props = defineProps({
    id: {
        type: String,
        default: '',
    },
    label: {
        type: String,
        default: '',
    },
    name: {
        type: String,
        default: '',
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    isMandatory: {
        type: Boolean,
        default: false,
    },
    error: String,
});

const model = defineModel({
    type: String,
    default: '',
});

const inputFecha = ref(null);
let calendario = null;

const aplicarEstadoDisabled = (estaDeshabilitado) => {
    if (!calendario) return;

    const esBloqueado = Boolean(estaDeshabilitado);

    if (calendario._input) {
        calendario._input.disabled = esBloqueado;
    }

    // Flatpickr crea `altInput` cuando `altInput: true` está activo
    if (calendario.altInput) {
        calendario.altInput.disabled = esBloqueado;
        calendario.altInput.classList.toggle('bg-gray-200', esBloqueado);
        calendario.altInput.classList.toggle('cursor-not-allowed', esBloqueado);
    }
};

onMounted(() => {
    calendario = flatpickr(inputFecha.value, {
        locale: Spanish,
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd-m-Y',
        allowInput: false,
        appendTo: inputFecha.value.closest('dialog') || document.body,
        onChange(selectedDates, dateStr) {
            model.value = dateStr;
        },
    });

    if (model.value) {
        calendario.setDate(model.value, false);
    }

    aplicarEstadoDisabled(props.disabled);
});

watch(
    () => props.disabled,
    (nuevoEstado) => {
        aplicarEstadoDisabled(nuevoEstado);
    }
);

watch(model, (newValue) => {
    if (calendario && newValue !== model.value) {
        // Evita bucles innecesarios
    }
    if (calendario) {
        const valorActual = calendario.input?.value ?? '';
        if ((newValue || '') !== valorActual) {
            calendario.setDate(newValue || null, false);
        }
    }
});

onBeforeUnmount(() => {
    calendario?.destroy();
});
</script>

<template>
    <div>
        <label :for="id" class="text-gray-600 text-sm">
            {{ label }} <span v-if="isMandatory" class="text-red-500 font-bold text-sm">(*)</span>
        </label>

        <input ref="inputFecha" type="text" :name="name" :disabled="disabled" placeholder="DD-MM-YYYY" :id="id"
            class="border-gray-300 w-full focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic"
            :class="{ 'bg-gray-200': disabled }" />

        <div v-if="error" class="text-sm text-red-500">{{ error }}</div>
    </div>
</template>