<script setup>
defineProps({
    alt: {
        type: String,
        default: 'Logo del sistema',
    },
    imgClass: {
        type: String,
        default: 'h-9 w-auto object-contain',
    },
});
</script>

<template>
    <img src="/images/logo_colegio_nsh.png" :alt="alt" :class="imgClass" />
</template>