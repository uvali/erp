<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    PencilIcon,
    TrashIcon,
    DocumentArrowDownIcon,
    PlusIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
    contract: Object,
});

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

const deleteContract = () => {
    if (confirm('Ești sigur că vrei să ștergi acest contract?')) {
        router.delete(route('contracts.destroy', props.contract.id));
    }
};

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

const paymentLabels = {
    one_time: 'Plată unică',
    monthly: 'Lunar',
    quarterly: 'Trimestrial',
    yearly: 'Anual',
    custom: 'Personalizat',
};

const contributionStatusColors = {
    pending: 'bg-yellow-100 text-yellow-800',
    received: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800',
};

const contributionStatusLabels = {
    pending: 'În așteptare',
    received: 'Primit',
    cancelled: 'Anulat',
};
</script>

<template>
    <Head :title="`Contract ${contract.contract_number}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ contract.contract_number }}</h2>
                    <p class="text-gray-500">{{ contract.title }}</p>
                </div>
                <div class="flex gap-2">
                    <Link :href="route('contracts.edit', contract.id)">
                        <SecondaryButton>
                            <PencilIcon class="h-4 w-4 mr-2" />
                            Editează
                        </SecondaryButton>
                    </Link>
                    <DangerButton @click="deleteContract">
                        <TrashIcon class="h-4 w-4 mr-2" />
                        Șterge
                    </DangerButton>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <!-- Progress Card -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-sm text-gray-500">Progres Încasare</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ formatCurrency(contract.paid_amount, contract.currency) }}
                                <span class="text-base font-normal text-gray-500">
                                    din {{ formatCurrency(contract.total_value, contract.currency) }}
                                </span>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-3xl font-bold" :class="contract.progress_percentage >= 100 ? 'text-green-600' : 'text-indigo-600'">
                                {{ contract.progress_percentage }}%
                            </p>
                            <p class="text-sm text-gray-500">
                                Rămas: {{ formatCurrency(contract.remaining_amount, contract.currency) }}
                            </p>
                        </div>
                    </div>
                    <div class="relative w-full bg-gray-200 rounded-full h-10 shadow-inner overflow-hidden">
                        <div
                            class="h-10 rounded-full transition-all duration-500 flex items-center justify-end pr-3"
                            :class="contract.progress_percentage >= 100 ? 'bg-gradient-to-r from-green-400 to-green-600' : 'bg-gradient-to-r from-indigo-400 to-indigo-600'"
                            :style="{ width: Math.max(Math.min(contract.progress_percentage, 100), 8) + '%' }"
                        >
                            <span v-if="contract.progress_percentage >= 15" class="text-white font-bold text-sm drop-shadow">
                                {{ contract.progress_percentage }}%
                            </span>
                        </div>
                        <span v-if="contract.progress_percentage < 15" class="absolute inset-0 flex items-center justify-center text-gray-600 font-bold text-sm">
                            {{ contract.progress_percentage }}%
                        </span>
                    </div>
                </div>
            </div>

            <!-- Contract Info -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Informații Contract</h3>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Sponsor</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <Link :href="route('sponsors.show', contract.sponsor?.id)" class="text-indigo-600 hover:underline">
                                    {{ contract.sponsor?.name }}
                                </Link>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tip Contract</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ typeLabels[contract.type] }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span :class="[statusColors[contract.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[contract.status] }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Program Plată</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ paymentLabels[contract.payment_schedule] }}
                                <span v-if="contract.installments"> ({{ contract.installments }} rate)</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Perioadă</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ formatDate(contract.start_date) }} - {{ formatDate(contract.end_date) }}
                            </dd>
                        </div>
                        <div v-if="contract.signed_date">
                            <dt class="text-sm font-medium text-gray-500">Data Semnării</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ formatDate(contract.signed_date) }}</dd>
                        </div>
                        <div v-if="contract.signed_by">
                            <dt class="text-sm font-medium text-gray-500">Semnat de</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ contract.signed_by }}</dd>
                        </div>
                        <div v-if="contract.notes" class="md:col-span-2 lg:col-span-3">
                            <dt class="text-sm font-medium text-gray-500">Note</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ contract.notes }}</dd>
                        </div>
                    </dl>

                    <div v-if="contract.document_path" class="mt-6 pt-4 border-t border-gray-200">
                        <a
                            :href="`/storage/${contract.document_path}`"
                            target="_blank"
                            class="inline-flex items-center text-indigo-600 hover:text-indigo-800"
                        >
                            <DocumentArrowDownIcon class="h-5 w-5 mr-2" />
                            Descarcă Document Contract
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contributions -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">
                        Contribuții
                        <span class="text-sm font-normal text-gray-500">({{ contract.contributions?.length || 0 }})</span>
                    </h3>
                    <Link :href="route('contributions.create') + `?contract=${contract.id}&sponsor=${contract.sponsor_id}`">
                        <PrimaryButton>
                            <PlusIcon class="h-4 w-4 mr-2" />
                            Adaugă Contribuție
                        </PrimaryButton>
                    </Link>
                </div>
                <div class="overflow-x-auto">
                    <table v-if="contract.contributions?.length" class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tip</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sumă</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="contribution in contract.contributions" :key="contribution.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ formatDate(contribution.contribution_date) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ contribution.contribution_type?.name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ formatCurrency(contribution.amount, contribution.currency) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="[contributionStatusColors[contribution.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                        {{ contributionStatusLabels[contribution.status] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <Link :href="route('contributions.show', contribution.id)" class="text-indigo-600 hover:text-indigo-900">
                                        Vezi
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <p v-else class="px-6 py-8 text-center text-gray-500">
                        Nu există contribuții înregistrate pentru acest contract.
                    </p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
