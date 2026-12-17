<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';

const props = defineProps({
    exito: {
        type: String,
        default: null,
    },
    error: {
        type: String,
        default: null,
    },
    duracion: {
        type: Number,
        default: 4000,
    },
});

const visible = ref(false);
let timer = null;

const mensaje = computed(() => props.exito || props.error || null);
const esExito = computed(() => Boolean(props.exito));

const limpiarTimer = () => {
    if (timer) {
        clearTimeout(timer);
        timer = null;
    }
};

watch(
    [() => props.exito, () => props.error],
    ([nuevoExito, nuevoError]) => {
        limpiarTimer();

        if (nuevoExito || nuevoError) {
            visible.value = true;

            if (props.duracion > 0) {
                timer = setTimeout(() => {
                    visible.value = false;
                }, props.duracion);
            }
        } else {
            visible.value = false;
        }
    },
    { immediate: true }
);

onBeforeUnmount(() => {
    limpiarTimer();
});
</script>

<template>
    <transition name="flash">
        <div v-if="visible && mensaje" role="alert"
            class="fixed bottom-5 right-5 z-50 h-14 w-[90%] max-w-md rounded-xl shadow-lg"
            :class="esExito ? 'bg-emerald-600' : 'bg-red-600'">
            <div class="flex h-full w-full items-center justify-between px-4 font-bold text-white">
                <span class="w-full text-center text-sm">
                    ¡{{ mensaje }}!
                </span>
                <button type="button" @click="visible = false"
                    class="ml-3 text-xs font-semibold opacity-90 hover:opacity-100" aria-label="Cerrar mensaje">
                    ✕
                </button>
            </div>
        </div>
    </transition>
</template>

<style scoped>
.flash-enter-from {
    opacity: 0;
    transform: translateY(-60px);
}

.flash-enter-to {
    opacity: 1;
    transform: translateY(0);
}

.flash-enter-active {
    animation: wobble 0.8s ease;
}

.flash-leave-active {
    transition: all 400ms ease;
}

.flash-leave-from {
    opacity: 1;
    transform: translateY(0);
}

.flash-leave-to {
    opacity: 0;
    transform: translateY(-60px);
}

@keyframes wobble {
    0% {
        transform: translateY(-60px);
        opacity: 0;
    }

    50% {
        transform: translateY(0px);
        opacity: 1;
    }

    60% {
        transform: translateX(8px);
    }

    70% {
        transform: translateX(-8px);
    }

    80% {
        transform: translateX(4px);
    }

    90% {
        transform: translateX(-4px);
    }

    100% {
        transform: translateX(0px);
    }
}
</style>