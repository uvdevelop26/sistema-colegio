<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: String,
    active: Boolean,
});

const classes = computed(() => {
    return props.active
        ? 'inline-flex items-center w-full px-2 py-2 rounded-2xl text-sm font-medium leading-5 text-white bg-sky-600 focus:outline-none transition duration-150 ease-in-out'
        : 'inline-flex items-center w-full px-2 py-2 rounded-2xl text-sm font-medium leading-5 hover:text-white hover:bg-sky-600 focus:outline-none focus:text-white focus:bg-sky-600 transition duration-150 ease-in-out';
});
</script>

<template>
    <Link :href="href" :class="classes">
        <slot />
    </Link>
</template>
