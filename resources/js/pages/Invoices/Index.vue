<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import Modal from '@/Components/Modal.vue';

defineProps({
    invoices: {
        type: Array,
        default: () => [],
    },
    mode: {
        type: String,
        default: 'buyer',
    },
});

const showRawModal = ref(false);
const selectedInvoice = ref(null);
const checkingReference = ref(null);

const formatPrice = (price) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(price);

const formatDate = (date) =>
    new Date(date).toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });

const getStatus = (invoice) => {
    const status = invoice.raw_response?.data?.status
        ?? invoice.raw_response?.status
        ?? 'UNKNOWN';

    return String(status).toUpperCase();
};

const getCheckoutUrl = (invoice) =>
    invoice.raw_response?.data?.checkout_url ?? null;

const statusClass = (status) => {
    const map = {
        PAID: 'bg-green-100 text-green-700',
        UNPAID: 'bg-amber-100 text-amber-700',
        EXPIRED: 'bg-red-100 text-red-700',
        FAILED: 'bg-red-100 text-red-700',
    };

    return map[status] ?? 'bg-slate-100 text-slate-700';
};

const openRawModal = (invoice) => {
    selectedInvoice.value = invoice;
    showRawModal.value = true;
};

const closeRawModal = () => {
    showRawModal.value = false;
    selectedInvoice.value = null;
};

const checkStatus = (invoice) => {
    checkingReference.value = invoice.tripay_reference;

    router.post(`/invoices/${invoice.tripay_reference}/check-status`, {}, {
        preserveScroll: true,
        onFinish: () => {
            checkingReference.value = null;
        },
    });
};
</script>

<template>
    <DashboardLayout :title="mode === 'admin' ? 'Log Invoice' : 'Invoice Saya'">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Reference</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Produk</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pembeli</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="invoice in invoices" :key="invoice.id" class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm font-medium text-slate-900">
                            {{ invoice.tripay_reference }}
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-700">
                            <p>{{ invoice.product?.name ?? '-' }}</p>
                            <p class="text-xs text-slate-500">
                                {{ invoice.product ? formatPrice(invoice.product.price) : '-' }}
                            </p>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-700">
                            <p>{{ invoice.buyer_email }}</p>
                            <p class="text-xs text-slate-500">{{ invoice.buyer_phone }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span
                                class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"
                                :class="statusClass(getStatus(invoice))"
                            >
                                {{ getStatus(invoice) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-500">
                            {{ formatDate(invoice.created_at) }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-2">
                                <button
                                    type="button"
                                    class="rounded-md border border-emerald-200 px-3 py-1.5 text-xs font-medium text-emerald-700 hover:bg-emerald-50 disabled:cursor-not-allowed disabled:opacity-60"
                                    :disabled="checkingReference === invoice.tripay_reference"
                                    @click="checkStatus(invoice)"
                                >
                                    {{ checkingReference === invoice.tripay_reference ? 'Mengecek...' : 'Cek Status' }}
                                </button>
                                <a
                                    v-if="getCheckoutUrl(invoice)"
                                    :href="getCheckoutUrl(invoice)"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="rounded-md border border-indigo-200 px-3 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-50"
                                >
                                    Bayar
                                </a>
                                <button
                                    type="button"
                                    class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    @click="openRawModal(invoice)"
                                >
                                    Raw JSON
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="invoices.length === 0">
                        <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">
                            Belum ada invoice.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Modal
            :show="showRawModal"
            title="Raw Response TriPay"
            max-width="3xl"
            @close="closeRawModal"
        >
            <pre
                v-if="selectedInvoice"
                class="max-h-[28rem] overflow-auto rounded-lg bg-slate-900 p-4 text-xs leading-relaxed text-green-300"
            >{{ JSON.stringify(selectedInvoice.raw_response, null, 2) }}</pre>
        </Modal>
    </DashboardLayout>
</template>
