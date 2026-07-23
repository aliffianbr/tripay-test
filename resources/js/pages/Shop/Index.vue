<script setup>
import { computed, ref, watch } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    products: {
        type: Array,
        default: () => [],
    },
    checkoutProduct: {
        type: Object,
        default: null,
    },
    paymentChannels: {
        type: Array,
        default: () => [],
    },
    checkoutError: {
        type: String,
        default: null,
    },
});

const showCheckoutModal = ref(false);

const form = useForm({
    payment_method: '',
    buyer_email: '',
    buyer_phone: '',
});

const formatPrice = (price) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(price);

const activeChannels = computed(() =>
    props.paymentChannels.filter((channel) => channel.active),
);

const openCheckout = (product) => {
    router.get(`/checkout/${product.id}`, {}, {
        preserveScroll: true,
        onSuccess: () => {
            showCheckoutModal.value = true;
        },
    });
};

const closeCheckout = () => {
    showCheckoutModal.value = false;
    form.reset();
    form.clearErrors();
};

const submitCheckout = () => {
    if (! props.checkoutProduct) {
        return;
    }

    form.post(`/checkout/${props.checkoutProduct.id}`, {
        preserveScroll: true,
        onSuccess: () => closeCheckout(),
    });
};

watch(
    () => props.checkoutProduct,
    (product) => {
        if (product) {
            showCheckoutModal.value = true;
            form.reset();
            form.clearErrors();
        }
    },
    { immediate: true },
);
</script>

<template>
    <DashboardLayout title="Katalog Toko">
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            <article
                v-for="product in products"
                :key="product.id"
                class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
            >
                <div class="border-b border-slate-100 bg-slate-50 px-5 py-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">
                        {{ product.sku }}
                    </p>
                    <h3 class="mt-1 text-lg font-semibold text-slate-900">{{ product.name }}</h3>
                </div>

                <div class="space-y-3 px-5 py-4">
                    <p class="text-2xl font-bold text-slate-900">{{ formatPrice(product.price) }}</p>
                    <p class="text-sm text-slate-500">Ref: {{ product.reference }}</p>
                    <button
                        type="button"
                        class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                        @click="openCheckout(product)"
                    >
                        Beli
                    </button>
                </div>
            </article>
        </div>

        <div v-if="products.length === 0" class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
            <p class="text-slate-500">Belum ada produk tersedia.</p>
        </div>

        <Modal
            :show="showCheckoutModal"
            title="Checkout Produk"
            max-width="2xl"
            @close="closeCheckout"
        >
            <div v-if="checkoutProduct" class="space-y-5">
                <div class="rounded-lg bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-900">{{ checkoutProduct.name }}</p>
                    <p class="mt-1 text-lg font-bold text-indigo-600">
                        {{ formatPrice(checkoutProduct.price) }}
                    </p>
                </div>

                <div
                    v-if="checkoutError"
                    class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
                >
                    {{ checkoutError }}
                </div>

                <form class="space-y-4" @submit.prevent="submitCheckout">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">
                            Metode Pembayaran
                        </label>
                        <select
                            v-model="form.payment_method"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                            required
                        >
                            <option value="" disabled>Pilih metode pembayaran</option>
                            <option
                                v-for="channel in activeChannels"
                                :key="channel.code"
                                :value="channel.code"
                            >
                                {{ channel.name }} ({{ channel.group }})
                            </option>
                        </select>
                        <p v-if="form.errors.payment_method" class="mt-1 text-sm text-red-600">
                            {{ form.errors.payment_method }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Email Pembeli</label>
                        <input
                            v-model="form.buyer_email"
                            type="email"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                            placeholder="email@example.com"
                            required
                        />
                        <p v-if="form.errors.buyer_email" class="mt-1 text-sm text-red-600">
                            {{ form.errors.buyer_email }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">No. Telepon</label>
                        <input
                            v-model="form.buyer_phone"
                            type="text"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                            placeholder="08123456789"
                            required
                        />
                        <p v-if="form.errors.buyer_phone" class="mt-1 text-sm text-red-600">
                            {{ form.errors.buyer_phone }}
                        </p>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button
                            type="button"
                            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                            @click="closeCheckout"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50"
                            :disabled="form.processing || activeChannels.length === 0"
                        >
                            {{ form.processing ? 'Memproses...' : 'Bayar Sekarang' }}
                        </button>
                    </div>
                </form>
            </div>
        </Modal>
    </DashboardLayout>
</template>
