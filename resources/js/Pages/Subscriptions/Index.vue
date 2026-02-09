<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import {
    PlusIcon,
    MagnifyingGlassIcon,
    ExclamationTriangleIcon,
    CurrencyDollarIcon,
    CalendarIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
    subscriptions: Object,
    expiringSoon: Array,
    filters: Object,
    stats: Object,
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const billing_cycle = ref(props.filters.billing_cycle || '');

watch([search, status, billing_cycle], ([s, st, bc]) => {
    router.get(route('subscriptions.index'), {
        search: s || undefined,
        status: st || undefined,
        billing_cycle: bc || undefined,
    }, { preserveState: true, replace: true });
});

const statusLabels = {
    active: 'Activ',
    cancelled: 'Anulat',
    expired: 'Expirat',
};

const statusColors = {
    active: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800',
    expired: 'bg-gray-100 text-gray-800',
};

const cycleLabels = {
    monthly: 'Lunar',
    quarterly: 'Trimestrial',
    yearly: 'Anual',
    one_time: 'O singură dată',
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('ro-RO');
};

const formatCurrency = (amount, currency = 'RON') => {
    return new Intl.NumberFormat('ro-RO', {
        style: 'currency',
        currency: currency,
    }).format(amount || 0);
};

const deleteSubscription = (sub) => {
    if (confirm(`Ești sigur că vrei să ștergi abonamentul "${sub.name}"?`)) {
        router.delete(route('subscriptions.destroy', sub.id));
    }
};
</script>

<template>
    <Head title="Abonamente" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Abonamente</h2>
                <Link :href="route('subscriptions.create')">
                    <PrimaryButton>
                        <PlusIcon class="h-4 w-4 mr-2" />
                        Adaugă Abonament
                    </PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="h-12 w-12 rounded-lg bg-indigo-100 flex items-center justify-center">
                            <CalendarIcon class="h-6 w-6 text-indigo-600" />
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Abonamente Active</p>
                            <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="h-12 w-12 rounded-lg bg-green-100 flex items-center justify-center">
                            <CurrencyDollarIcon class="h-6 w-6 text-green-600" />
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Cost Lunar Estimat</p>
                            <p class="text-2xl font-bold text-gray-900">{{ formatCurrency(stats.monthly_cost) }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="h-12 w-12 rounded-lg bg-blue-100 flex items-center justify-center">
                            <CurrencyDollarIcon class="h-6 w-6 text-blue-600" />
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Cost Anual Estimat</p>
                            <p class="text-2xl font-bold text-gray-900">{{ formatCurrency(stats.yearly_cost) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Expiring Soon Alert -->
            <div v-if="expiringSoon.length > 0" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-start">
                    <ExclamationTriangleIcon class="h-5 w-5 text-yellow-600 mt-0.5" />
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">Abonamente care expiră în 30 zile</h3>
                        <ul class="mt-2 text-sm text-yellow-700 list-disc list-inside">
                            <li v-for="sub in expiringSoon" :key="sub.id">
                                <Link :href="route('subscriptions.show', sub.id)" class="hover:underline">
                                    {{ sub.name }} - expiră {{ formatDate(sub.end_date) }}
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white shadow rounded-lg p-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="relative md:col-span-2">
                        <MagnifyingGlassIcon class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
                        <TextInput
                            v-model="search"
                            type="text"
                            placeholder="Caută după nume sau provider..."
                            class="pl-10 w-full"
                        />
                    </div>
                    <div>
                        <select v-model="status" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Toate statusurile</option>
                            <option value="active">Activ</option>
                            <option value="cancelled">Anulat</option>
                            <option value="expired">Expirat</option>
                        </select>
                    </div>
                    <div>
                        <select v-model="billing_cycle" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Toate ciclurile</option>
                            <option value="monthly">Lunar</option>
                            <option value="quarterly">Trimestrial</option>
                            <option value="yearly">Anual</option>
                            <option value="one_time">O singură dată</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Abonament</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Provider</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cost</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ciclu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expirare</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="relative px-6 py-3"><span class="sr-only">Acțiuni</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="sub in subscriptions.data" :key="sub.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <Link :href="route('subscriptions.show', sub.id)" class="text-sm font-medium text-gray-900 hover:text-indigo-600">
                                    {{ sub.name }}
                                </Link>
                                <p v-if="sub.service || sub.platform" class="text-sm text-gray-500">
                                    {{ sub.service?.name || sub.platform?.name }}
                                </p>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ sub.provider }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ formatCurrency(sub.cost, sub.currency) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ cycleLabels[sub.billing_cycle] }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ formatDate(sub.end_date) }}</td>
                            <td class="px-6 py-4">
                                <span :class="[statusColors[sub.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[sub.status] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <Link :href="route('subscriptions.edit', sub.id)" class="text-indigo-600 hover:text-indigo-900 mr-3">Editează</Link>
                                <button @click="deleteSubscription(sub)" class="text-red-600 hover:text-red-900">Șterge</button>
                            </td>
                        </tr>
                        <tr v-if="subscriptions.data.length === 0">
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                Nu există abonamente.
                            </td>
                        </tr>
                    </tbody>
                </table>

                <Pagination :links="subscriptions.links" class="p-4 border-t" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
