<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    href: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <Link :href="href"
        class="px-3 py-2 relative overflow-hidden inline-flex items-center  bg-escuela-gradiente rounded-2xl text-white shadow transition group">
        <!-- Capa blanca transparente en hover -->
        <span aria-hidden="true"
            class="pointer-events-none absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity">
        </span>
        <!-- contenido -->
        <slot />
    </Link>
</template>
