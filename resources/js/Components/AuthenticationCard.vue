<template>
    <div class="pt-6 px-2 min-h-screen bg-gray-100 flex justify-center items-center sm:pt-0">
        <div class="w-full max-w-lg border shadow-md rounded-lg overflow-hidden flex flex-col md:flex-row">
            <div class="h-52 p-3 bg-escuela-gradiente border border-r overflow-hidden flex flex-col items-center justify-center md:flex-1 md:h-auto">
                <slot name="logo" />
            </div>
            <div class="p-4 bg-white md:flex-1">
                <slot />
            </div>
        </div>
    </div>
</template>