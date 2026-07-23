<script setup>
defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    title: {
        type: String,
        default: '',
    },
    maxWidth: {
        type: String,
        default: 'lg',
    },
});

const emit = defineEmits(['close']);

const widthClass = {
    sm: 'max-w-sm',
    md: 'max-w-md',
    lg: 'max-w-lg',
    xl: 'max-w-xl',
    '2xl': 'max-w-2xl',
    '3xl': 'max-w-3xl',
    '4xl': 'max-w-4xl',
};
</script>

<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center px-4 py-8">
                <div class="fixed inset-0 bg-slate-900/50" @click="emit('close')" />

                <div
                    class="relative w-full rounded-xl bg-white shadow-xl"
                    :class="widthClass[maxWidth] || widthClass.lg"
                >
                    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-slate-900">{{ title }}</h3>
                        <button
                            type="button"
                            class="rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600"
                            @click="emit('close')"
                        >
                            ✕
                        </button>
                    </div>

                    <div class="px-6 py-5">
                        <slot />
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>
