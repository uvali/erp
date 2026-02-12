<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    contributions: Object,
    contributionTypes: Array,
    sponsors: Array,
    filters: Object,
    totals: Object,
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const type = ref(props.filters.type || '');

watch([search, status, type], () => {
    router.get(route('contributions.index'), {
        search: search.value,
        status: status.value,
        type: type.value,
    }, { preserveState: true, replace: true });
}, { debounce: 300 });

const formatCurrency = (amount, currency = 'RON') => {
    return new Intl.NumberFormat('ro-RO', { style: 'currency', currency }).format(amount || 0);
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('ro-RO');
};

const statusLabels = { pending: 'În așteptare', received: 'Primită', cancelled: 'Anulată' };

const truncateText = (text, maxLength = 25) => {
    if (!text) return '-';
    return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
};
const statusColors = {
    pending: 'bg-yellow-100 text-yellow-800',
    received: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800',
};
</script>

<template>
    <Head title="Contribuții" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Contribuții</h2>
                <Link :href="route('contributions.create')">
                    <PrimaryButton><PlusIcon class="h-4 w-4 mr-2" />Adaugă Contribuție</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="px-4 sm:px-0">
            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow p-4">
                    <p class="text-sm text-gray-500">Total Primit</p>
                    <p class="text-2xl font-bold text-green-600">{{ formatCurrency(totals.received) }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <p class="text-sm text-gray-500">În Așteptare</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ formatCurrency(totals.pending) }}</p>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white shadow rounded-lg mb-6 p-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="relative">
                        <MagnifyingGlassIcon class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
                        <TextInput v-model="search" type="text" placeholder="Caută..." class="pl-10" />
                    </div>
                    <select v-model="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toate statusurile</option>
                        <option value="pending">În așteptare</option>
                        <option value="received">Primită</option>
                        <option value="cancelled">Anulată</option>
                    </select>
                    <select v-model="type" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toate tipurile</option>
                        <option v-for="t in contributionTypes" :key="t.id" :value="t.id">{{ t.name }}</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 table-fixed">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="pl-4 pr-2 py-3 text-left text-xs font-medium text-gray-500 uppercase w-28">Referință</th>
                            <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase w-36">Sponsor</th>
                            <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase w-28">Tip</th>
                            <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase">Descriere</th>
                            <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase w-28">Sumă</th>
                            <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase w-24">Data</th>
                            <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase w-28">Status</th>
                            <th class="relative pl-2 pr-4 py-3 w-32"><span class="sr-only">Acțiuni</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="contribution in contributions.data" :key="contribution.id" class="hover:bg-gray-50">
                            <td class="pl-4 pr-2 py-4 text-sm font-medium text-gray-900 truncate">
                                {{ contribution.reference_number }}
                            </td>
                            <td class="px-2 py-4 text-sm text-gray-900 truncate">
                                {{ contribution.sponsor?.name || 'Anonim' }}
                            </td>
                            <td class="px-2 py-4 text-sm text-gray-500 truncate">
                                {{ contribution.contribution_type?.name }}
                            </td>
                            <td class="px-2 py-4 text-sm text-gray-500">
                                <span class="cursor-help" :title="contribution.description">
                                    {{ truncateText(contribution.description, 25) }}
                                </span>
                            </td>
                            <td class="px-2 py-4 text-sm font-medium truncate">
                                <span v-if="contribution.amount" class="text-green-600">{{ formatCurrency(contribution.amount, contribution.currency) }}</span>
                                <span v-else class="text-gray-500 italic">În natură</span>
                            </td>
                            <td class="px-2 py-4 text-sm text-gray-500">
                                {{ formatDate(contribution.contribution_date) }}
                            </td>
                            <td class="px-2 py-4">
                                <span :class="[statusColors[contribution.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[contribution.status] }}
                                </span>
                            </td>
                            <td class="pl-2 pr-4 py-4 text-right text-sm font-medium">
                                <Link :href="route('contributions.show', contribution.id)" class="text-indigo-600 hover:text-indigo-900 mr-2">Vezi</Link>
                                <Link :href="route('contributions.edit', contribution.id)" class="text-indigo-600 hover:text-indigo-900">Editează</Link>
                            </td>
                        </tr>
                        <tr v-if="contributions.data.length === 0">
                            <td colspan="8" class="px-6 py-4 text-center text-gray-500">Nu există contribuții.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <Pagination :links="contributions.links" />
        </div>
    </AuthenticatedLayout>
</template>
