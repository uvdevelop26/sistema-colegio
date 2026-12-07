<script setup>
import { onMounted, ref } from 'vue';

defineProps({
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
    isMandatory: {
        type: Boolean,
        default: false,
    },
    disabled: {
        type: Boolean,
        default: false
    },
    placeholder: {
        type: String,
        default: '',
    },
    error: String
});

defineEmits(['update:modelValue']);

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <div>
        <label :for="id" class="text-gray-600 text-sm">
            {{ label }} <span v-if="isMandatory" class="text-red-500 font-bold text-sm">(*)</span>
        </label>
        <input ref="input" :type="type" :name="name" :disabled="disabled" :placeholder="placeholder" :id="id"
            class="border-gray-300 w-full focus:border-sky-600 focus:ring-sky-600 rounded-md shadow-sm placeholder:text-xs placeholder:italic"
            :class="{ 'bg-gray-200': disabled }"
            :value="modelValue" @input="$emit('update:modelValue', $event.target.value)">
        <div v-if="error" class="text-sm text-red-500">{{ error }}</div>
    </div>
</template>
