<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { MagnifyingGlassIcon, PlusIcon, DocumentTextIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    contracts: Object,
    sponsors: Array,
    filters: Object,
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const type = ref(props.filters.type || '');
const sponsorId = ref(props.filters.sponsor_id || '');

watch([search, status, type, sponsorId], () => {
    router.get(route('contracts.index'), {
        search: search.value,
        status: status.value,
        type: type.value,
        sponsor_id: sponsorId.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, { debounce: 300 });

const statusLabels = {
    draft: 'Ciornă',
    pending_signature: 'Așteptare semnătură',
    active: 'Activ',
    completed: 'Finalizat',
    cancelled: 'Anulat',
    expired: 'Expirat',
};

const statusColors = {
    draft: 'bg-gray-100 text-gray-800',
    pending_signature: 'bg-yellow-100 text-yellow-800',
    active: 'bg-green-100 text-green-800',
    completed: 'bg-blue-100 text-blue-800',
    cancelled: 'bg-red-100 text-red-800',
    expired: 'bg-orange-100 text-orange-800',
};

const typeLabels = {
    sponsorship: 'Sponsorizare',
    donation: 'Donație',
};

const formatCurrency = (amount, currency = 'RON') => {
    return new Intl.NumberFormat('ro-RO', {
        style: 'currency',
        currency: currency,
    }).format(amount || 0);
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('ro-RO');
};
</script>

<template>
    <Head title="Contracte" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Contracte</h2>
                <Link :href="route('contracts.create')">
                    <PrimaryButton>
                        <PlusIcon class="h-4 w-4 mr-2" />
                        Contract Nou
                    </PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="px-4 sm:px-0">
            <!-- Filters -->
            <div class="bg-white shadow rounded-lg mb-6 p-4">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div class="relative md:col-span-2">
                        <MagnifyingGlassIcon class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
                        <TextInput
                            v-model="search"
                            type="text"
                            placeholder="Caută contracte..."
                            class="pl-10 w-full"
                        />
                    </div>
                    <select v-model="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toate statusurile</option>
                        <option v-for="(label, key) in statusLabels" :key="key" :value="key">{{ label }}</option>
                    </select>
                    <select v-model="type" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toate tipurile</option>
                        <option v-for="(label, key) in typeLabels" :key="key" :value="key">{{ label }}</option>
                    </select>
                    <select v-model="sponsorId" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toți sponsorii</option>
                        <option v-for="sponsor in sponsors" :key="sponsor.id" :value="sponsor.id">{{ sponsor.name }}</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Contract
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Sponsor
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Valoare
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Progres Plată
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Perioadă
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only">Acțiuni</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="contract in contracts.data" :key="contract.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <DocumentTextIcon class="h-5 w-5 text-gray-400 mr-3" />
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ contract.contract_number }}</div>
                                        <div class="text-sm text-gray-500">{{ contract.title }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <Link :href="route('sponsors.show', contract.sponsor?.id)" class="text-sm text-indigo-600 hover:underline">
                                    {{ contract.sponsor?.name }}
                                </Link>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ formatCurrency(contract.total_value, contract.currency) }}
                                </div>
                                <div class="text-xs text-gray-500">{{ typeLabels[contract.type] }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-1 mr-2">
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div
                                                class="h-2 rounded-full"
                                                :class="contract.progress_percentage >= 100 ? 'bg-green-500' : 'bg-indigo-500'"
                                                :style="{ width: contract.progress_percentage + '%' }"
                                            ></div>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500">{{ contract.progress_percentage }}%</span>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ formatCurrency(contract.paid_amount, contract.currency) }} încasat
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ formatDate(contract.start_date) }}</div>
                                <div class="text-sm text-gray-500">{{ formatDate(contract.end_date) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="[statusColors[contract.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[contract.status] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <Link :href="route('contracts.show', contract.id)" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    Vezi
                                </Link>
                                <Link :href="route('contracts.edit', contract.id)" class="text-indigo-600 hover:text-indigo-900">
                                    Editează
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="contracts.data.length === 0">
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                Nu există contracte înregistrate.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Pagination :links="contracts.links" />
        </div>
    </AuthenticatedLayout>
</template>
