<script setup>
import { computed, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
    title: {
        type: String,
        default: 'TriPay e-Commerce',
    },
});

const page = usePage();
const mode = ref(localStorage.getItem('app_mode') || 'buyer');

watch(mode, (value) => {
    localStorage.setItem('app_mode', value);
});

const buyerMenus = [
    { label: 'Katalog Toko', href: '/', routeName: 'shop.index' },
    { label: 'Invoice Saya', href: '/invoices', routeName: 'invoices.index' },
];

const adminMenus = [
    { label: 'Kelola Produk', href: '/admin/products', routeName: 'admin.products.index' },
    { label: 'Log Invoice', href: '/admin/invoices', routeName: 'admin.invoices.index' },
];

const activeMenus = computed(() => (mode.value === 'admin' ? adminMenus : buyerMenus));

const isActive = (href) => {
    const current = page.url.split('?')[0];

    if (href === '/') {
        return current === '/';
    }

    return current.startsWith(href);
};
</script>

<template>
    <div class="min-h-screen bg-slate-100">
        <div class="flex min-h-screen">
            <aside class="flex w-64 flex-col border-r border-slate-200 bg-white">
                <div class="border-b border-slate-200 px-6 py-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">TriPay Test</p>
                    <h1 class="mt-1 text-lg font-bold text-slate-900">e-Commerce</h1>
                </div>

                <nav class="flex-1 space-y-1 px-3 py-4">
                    <p class="px-3 text-xs font-semibold uppercase tracking-wide text-slate-400">
                        {{ mode === 'admin' ? 'Mode Admin' : 'Mode Pembeli' }}
                    </p>

                    <Link
                        v-for="item in activeMenus"
                        :key="item.href"
                        :href="item.href"
                        class="block rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="isActive(item.href)
                            ? 'bg-indigo-50 text-indigo-700'
                            : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"
                    >
                        {{ item.label }}
                    </Link>
                </nav>

                <div class="border-t border-slate-200 p-4">
                    <p class="mb-2 text-xs font-medium text-slate-500">Switch Mode</p>
                    <div class="grid grid-cols-2 gap-2 rounded-lg bg-slate-100 p-1">
                        <button
                            type="button"
                            class="rounded-md px-3 py-2 text-xs font-semibold transition"
                            :class="mode === 'buyer'
                                ? 'bg-white text-indigo-700 shadow-sm'
                                : 'text-slate-600 hover:text-slate-900'"
                            @click="mode = 'buyer'"
                        >
                            Pembeli
                        </button>
                        <button
                            type="button"
                            class="rounded-md px-3 py-2 text-xs font-semibold transition"
                            :class="mode === 'admin'
                                ? 'bg-white text-indigo-700 shadow-sm'
                                : 'text-slate-600 hover:text-slate-900'"
                            @click="mode = 'admin'"
                        >
                            Admin
                        </button>
                    </div>
                </div>
            </aside>

            <main class="flex-1">
                <header class="border-b border-slate-200 bg-white px-8 py-5">
                    <h2 class="text-2xl font-bold text-slate-900">{{ title }}</h2>
                </header>

                <div class="px-8 py-6">
                    <div
                        v-if="page.props.flash?.success"
                        class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800"
                    >
                        {{ page.props.flash.success }}
                    </div>

                    <div
                        v-if="page.props.flash?.error"
                        class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
                    >
                        {{ page.props.flash.error }}
                    </div>

                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>
