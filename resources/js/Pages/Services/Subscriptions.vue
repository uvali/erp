<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ExclamationTriangleIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ subscriptions: Object, expiringSoon: Array, services: Array, platforms: Array });

const formatCurrency = (amount, currency = 'RON') => new Intl.NumberFormat('ro-RO', { style: 'currency', currency }).format(amount || 0);
const formatDate = (date) => date ? new Date(date).toLocaleDateString('ro-RO') : '-';
const billingLabels = { monthly: 'Lunar', quarterly: 'Trimestrial', yearly: 'Anual', one_time: 'O singură dată' };
</script>

<template>
    <Head title="Abonamente" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Abonamente și Licențe</h2>
                <Link :href="route('services.index')"><SecondaryButton>Înapoi la Servicii</SecondaryButton></Link>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <!-- Expiring Soon Alert -->
            <div v-if="expiringSoon.length" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-center mb-2">
                    <ExclamationTriangleIcon class="h-5 w-5 text-yellow-600 mr-2" />
                    <h3 class="font-medium text-yellow-800">Abonamente care expiră în curând</h3>
                </div>
                <ul class="space-y-1">
                    <li v-for="sub in expiringSoon" :key="sub.id" class="text-sm text-yellow-700">
                        <strong>{{ sub.name }}</strong> - expiră la {{ formatDate(sub.end_date) }}
                    </li>
                </ul>
            </div>

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nume</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Provider</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cost</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ciclul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Următoarea plată</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="sub in subscriptions.data" :key="sub.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ sub.name }}</div>
                                <div class="text-sm text-gray-500">{{ sub.service?.name || sub.platform?.name }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ sub.provider }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ formatCurrency(sub.cost, sub.currency) }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ billingLabels[sub.billing_cycle] }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ formatDate(sub.next_billing_date) }}</td>
                            <td class="px-6 py-4">
                                <span :class="[sub.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800', 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ sub.status }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <Pagination :links="subscriptions.links" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script>
import SecondaryButton from '@/Components/SecondaryButton.vue';
export default { components: { SecondaryButton } };
</script>
