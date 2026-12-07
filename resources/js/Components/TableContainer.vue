<script setup>


</script>
<template>
    <div class="w-full h-full relative overflow-y-auto rounded-md sm:rounded-lg border border-red-500">
        <slot />
        <div class="w-full h-8 text-indigo-500 flex items-center justify-center bg-red-600">
            <button class="focus:outline-none focus:ring-2 focus:ring-indigo-500">
                cargar más...
            </button>
        </div>
    </div>
</template>