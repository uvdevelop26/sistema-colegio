<script setup>
defineProps({
    loading: Boolean,
    type:{
        type: String,
        default: 'submit'
    }
});


</script>

<template>
    <button :disabled="loading" :type="type" class="w-32 h-9 bg-primary rounded-2xl text-xs font-medium text-white flex items-center justify-center cursor-pointer focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150">
        <div v-if="loading" class="btn-spinner mr-2" />
        <slot />
    </button>
</template>

