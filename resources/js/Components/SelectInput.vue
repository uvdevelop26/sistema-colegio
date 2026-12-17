<script setup>
import { onMounted, ref, computed } from "vue";

const props = defineProps({
    modelValue: {
        type: [String, Number],
        default: '',
    },
    label: String,
    id: String,
    disabled: Boolean,
    error: String,
    isMandatory: {
        type: Boolean,
        default: false,
    }
});

const emit = defineEmits(["update:modelValue"]);

const inputSelect = ref(null);

// Estado visual del select
const disabledState = computed(() => {
    return props.disabled ? 'bg-gray-200' : 'bg-white';
});

// Actualizar el valor del v-model
const actualizarValor = (event) => {
    emit("update:modelValue", event.target.value);
};

onMounted(() => {
    if (inputSelect.value?.hasAttribute("autofocus")) {
        inputSelect.value.focus();
    }
});

defineExpose({
    focus: () => inputSelect.value?.focus(),
    inputSelect
});
</script>

<template>
    <div>
        <label :for="id" class="text-gray-600 text-sm">
            {{ label }}
            <span v-if="isMandatory" class="text-red-500 font-bold text-sm">(*)</span>
        </label>

        <select ref="inputSelect" :id="id" :name="id" :value="modelValue ?? ''" :disabled="disabled"
            @change="actualizarValor"
            class="w-full border-gray-300 focus:border-secondary focus:ring-secondary rounded-md shadow-sm cursor-pointer"
            :class="disabledState">
            <slot />
        </select>

        <div v-if="error" class="text-sm text-red-500">
            {{ error }}
        </div>
    </div>
</template>
