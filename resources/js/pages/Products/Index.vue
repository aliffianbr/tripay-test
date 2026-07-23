<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    products: {
        type: Array,
        default: () => [],
    },
});

const showFormModal = ref(false);
const editingProduct = ref(null);

const form = useForm({
    sku: '',
    name: '',
    price: '',
    reference: '',
});

const formatPrice = (price) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(price);

const openCreateModal = () => {
    editingProduct.value = null;
    form.reset();
    form.clearErrors();
    showFormModal.value = true;
};

const openEditModal = (product) => {
    editingProduct.value = product;
    form.sku = product.sku;
    form.name = product.name;
    form.price = product.price;
    form.reference = product.reference;
    form.clearErrors();
    showFormModal.value = true;
};

const closeFormModal = () => {
    showFormModal.value = false;
    editingProduct.value = null;
    form.reset();
    form.clearErrors();
};

const submitForm = () => {
    if (editingProduct.value) {
        form.put(`/admin/products/${editingProduct.value.id}`, {
            preserveScroll: true,
            onSuccess: () => closeFormModal(),
        });

        return;
    }

    form.post('/admin/products', {
        preserveScroll: true,
        onSuccess: () => closeFormModal(),
    });
};

const deleteProduct = (product) => {
    if (! confirm(`Hapus produk "${product.name}"?`)) {
        return;
    }

    router.delete(`/admin/products/${product.id}`, {
        preserveScroll: true,
    });
};
</script>

<template>
    <DashboardLayout title="Kelola Produk">
        <div class="mb-6 flex items-center justify-between">
            <p class="text-sm text-slate-600">Kelola katalog produk untuk toko.</p>
            <button
                type="button"
                class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                @click="openCreateModal"
            >
                + Tambah Produk
            </button>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">SKU</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Harga</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Reference</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="product in products" :key="product.id" class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ product.sku }}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">{{ product.name }}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">{{ formatPrice(product.price) }}</td>
                        <td class="px-4 py-3 text-sm text-slate-500">{{ product.reference }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-2">
                                <button
                                    type="button"
                                    class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    @click="openEditModal(product)"
                                >
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50"
                                    @click="deleteProduct(product)"
                                >
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="products.length === 0">
                        <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">
                            Belum ada produk.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Modal
            :show="showFormModal"
            :title="editingProduct ? 'Edit Produk' : 'Tambah Produk'"
            max-width="lg"
            @close="closeFormModal"
        >
            <form class="space-y-4" @submit.prevent="submitForm">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">SKU</label>
                    <input
                        v-model="form.sku"
                        type="text"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                        required
                    />
                    <p v-if="form.errors.sku" class="mt-1 text-sm text-red-600">{{ form.errors.sku }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Nama Produk</label>
                    <input
                        v-model="form.name"
                        type="text"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                        required
                    />
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Harga (IDR)</label>
                    <input
                        v-model="form.price"
                        type="number"
                        min="1"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                        required
                    />
                    <p v-if="form.errors.price" class="mt-1 text-sm text-red-600">{{ form.errors.price }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Reference</label>
                    <input
                        v-model="form.reference"
                        type="text"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                        required
                    />
                    <p v-if="form.errors.reference" class="mt-1 text-sm text-red-600">{{ form.errors.reference }}</p>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button
                        type="button"
                        class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                        @click="closeFormModal"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </Modal>
    </DashboardLayout>
</template>
