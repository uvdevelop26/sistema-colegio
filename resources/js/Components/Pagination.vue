<script setup>
import { Link } from "@inertiajs/vue3";
import Icon from "./Icon.vue";

const props = defineProps({
    links: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(["change-page"]);

const changePage = (page) => {
    emit("change-page", page);
};

function getPageFromUrl(url) {
    if (!url) return 1;
    const queryString = url.split("?")[1];
    if (!queryString) return 1;
    const urlParams = new URLSearchParams(queryString);
    return urlParams.get("page") ? Number(urlParams.get("page")) : 1;
}

function esAnterior(link, index) {
    const label = String(link?.label ?? "").toLowerCase();
    return index === 0 || label.includes("previous") || label.includes("laquo");
}

function esSiguiente(link, index) {
    const label = String(link?.label ?? "").toLowerCase();
    return index === props.links.length - 1 || label.includes("next") || label.includes("raquo");
}
</script>

<template>
    <div v-if="links.length > 3">
        <div class="flex flex-wrap items-center justify-center gap-1">
            <template v-for="(link, key) in links" :key="key">
                <!-- Botón deshabilitado (link.url === null) -->
                <div v-if="link.url === null" aria-disabled="true"
                    :aria-label="esAnterior(link, key) ? 'Página anterior' : esSiguiente(link, key) ? 'Página siguiente' : undefined"
                    class="inline-flex items-center justify-center px-3.5 py-2.5 text-sm leading-4 text-gray-400 bg-gray-50 border border-gray-200 rounded cursor-not-allowed select-none">
                    <Icon v-if="esAnterior(link, key)" name="cheveron-right" class="w-4 h-4 fill-current rotate-180" />
                    <Icon v-else-if="esSiguiente(link, key)" name="cheveron-right" class="w-4 h-4 fill-current" />
                    <span v-else v-html="link.label" />
                </div>
                <!-- Botón activo / navegable -->
                <Link v-else :href="link.url"
                    :aria-label="esAnterior(link, key) ? 'Página anterior' : esSiguiente(link, key) ? 'Página siguiente' : `Ir a página ${link.label}`"
                    class="inline-flex items-center justify-center px-3.5 py-2.5 text-sm leading-4 border rounded transition-colors focus:outline-none focus:border-indigo-500 focus:text-indigo-500"
                    :class="link.active
                            ? 'bg-sky-600 text-white border-sky-600 font-semibold shadow-sm'
                            : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'
                        " @click.prevent="changePage(getPageFromUrl(link.url))">
                    <Icon v-if="esAnterior(link, key)" name="cheveron-right" class="w-4 h-4 fill-current rotate-180" />
                    <Icon v-else-if="esSiguiente(link, key)" name="cheveron-right" class="w-4 h-4 fill-current" />
                    <span v-else v-html="link.label" />
                </Link>
            </template>
        </div>
    </div>
</template>