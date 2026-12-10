<script setup>
import { onMounted, onBeforeUnmount, ref, watch } from 'vue';
import flatpickr from 'flatpickr';
import { Spanish } from 'flatpickr/dist/l10n/es.js';
import 'flatpickr/dist/flatpickr.min.css';

defineProps({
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
        default: false
    },
    isMandatory: {
        type: Boolean,
        default: false,
    },
    error: String
})

const model = defineModel({
    type: String,
    default: '',
});

const inputFecha = ref(null);

let calendario = null;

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
});

watch(model, (newValue) => {
    if (calendario && newValue !== calendario.input.value) {
        calendario.setDate(newValue || null, false);
    }
});

onBeforeUnmount(() => {
    calendario?.destroy();
});
</script>

<template>
    <div>
        <!-- label -->
        <label :for="id" class="text-gray-600 text-sm">
            {{ label }} <span v-if="isMandatory" class="text-red-500 font-bold text-sm">(*)</span>
        </label>
        <!-- input -->
        <input ref="inputFecha" type="text" :name="name" :disabled="disabled" placeholder="DD-MM-YYYY" :id="id"
            class="border-gray-300 w-full focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic"
            :class="{ 'bg-gray-200': disabled }" />
        <!-- error -->
        <div v-if="error" class="text-sm text-red-500">{{ error }}</div>
    </div>
</template>