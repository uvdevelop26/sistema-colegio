<script setup>
import { onMounted, ref } from "vue";

const props = defineProps({
    label: String,
    modelValue: String,
    id: String,
    disabled: {
        type: Boolean,
        default: false,
    },
    placeholder: {
        type: String,
        default: "",
    },
    isMandatory: {
        type: Boolean,
        default: false,
    },
    error: String,
});

const emit = defineEmits(["update:modelValue"]);

const textArea = ref(null);

const clearTextArea = () => {
    emit("update:modelValue", "");
};

onMounted(() => {
    if (textArea.value?.hasAttribute("autofocus")) {
        textArea.value.focus();
    }
});

defineExpose({
    focus: () => textArea.value?.focus(),
});
</script>

<template>
    <div>
        <label :for="id" class="text-gray-600 text-sm">
            {{ label }}
            <span v-if="isMandatory" class="text-red-500 font-bold text-sm">(*)</span>
        </label>

        <textarea :id="id" ref="textArea" :value="modelValue" :placeholder="placeholder" :disabled="disabled" cols="30"
            rows="4"
            class="p-2 w-full max-h-16 whitespace-normal border-gray-300 focus:border-secondary focus:ring-secondary rounded-md shadow-sm text-left placeholder:text-xs placeholder:italic"
            :class="{ 'bg-gray-200': disabled }" @input="emit('update:modelValue', $event.target.value)"></textarea>

        <div v-if="error" class="text-sm text-red-500">
            {{ error }}
        </div>
    </div>
</template>
