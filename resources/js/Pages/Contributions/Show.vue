<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { PencilIcon, TrashIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ contribution: Object });

const formatCurrency = (amount, currency = 'RON') => new Intl.NumberFormat('ro-RO', { style: 'currency', currency }).format(amount || 0);
const formatDate = (date) => date ? new Date(date).toLocaleDateString('ro-RO') : '-';

const deleteContribution = () => {
    if (confirm('Ești sigur că vrei să ștergi această contribuție?')) {
        router.delete(route('contributions.destroy', props.contribution.id));
    }
};

const statusLabels = { pending: 'În așteptare', received: 'Primită', cancelled: 'Anulată' };
const statusColors = { pending: 'bg-yellow-100 text-yellow-800', received: 'bg-green-100 text-green-800', cancelled: 'bg-red-100 text-red-800' };
</script>

<template>
    <Head :title="`Contribuție ${contribution.reference_number}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ contribution.reference_number }}</h2>
                    <p class="text-gray-500">{{ contribution.contribution_type?.name }}</p>
                </div>
                <div class="flex gap-2">
                    <Link :href="route('contributions.edit', contribution.id)">
                        <SecondaryButton><PencilIcon class="h-4 w-4 mr-2" />Editează</SecondaryButton>
                    </Link>
                    <DangerButton @click="deleteContribution"><TrashIcon class="h-4 w-4 mr-2" />Șterge</DangerButton>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Detalii Contribuție</h3>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Sponsor</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <Link v-if="contribution.sponsor" :href="route('sponsors.show', contribution.sponsor.id)" class="text-indigo-600 hover:underline">
                                    {{ contribution.sponsor.name }}
                                </Link>
                                <span v-else>Anonim</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span :class="[statusColors[contribution.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[contribution.status] }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Sumă</dt>
                            <dd class="mt-1 text-2xl font-bold text-green-600">{{ formatCurrency(contribution.amount, contribution.currency) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Metodă Plată</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ contribution.payment_method?.name || '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Data Contribuției</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ formatDate(contribution.contribution_date) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Data Scadentă</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ formatDate(contribution.due_date) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Nr. Chitanță</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ contribution.receipt_number || '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Nr. Factură</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ contribution.invoice_number || '-' }}</dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Descriere</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ contribution.description || '-' }}</dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Note</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ contribution.notes || '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
