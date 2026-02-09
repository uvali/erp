<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    PencilIcon,
    TrashIcon,
    GlobeAltIcon,
    PlusIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
    platform: Object,
});

const deletePlatform = () => {
    if (confirm('Ești sigur că vrei să ștergi această platformă?')) {
        router.delete(route('platforms.destroy', props.platform.id));
    }
};

const typeLabels = {
    website: 'Website',
    social_media: 'Social Media',
    application: 'Aplicație',
    other: 'Altele',
};

const statusLabels = {
    active: 'Activ',
    inactive: 'Inactiv',
    maintenance: 'Mentenanță',
};

const statusColors = {
    active: 'bg-green-100 text-green-800',
    inactive: 'bg-gray-100 text-gray-800',
    maintenance: 'bg-yellow-100 text-yellow-800',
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
</script>

<template>
    <Head :title="platform.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ platform.name }}</h2>
                    <p class="text-gray-500">{{ typeLabels[platform.type] }}</p>
                </div>
                <div class="flex gap-2">
                    <Link :href="route('platforms.edit', platform.id)">
                        <SecondaryButton>
                            <PencilIcon class="h-4 w-4 mr-2" />
                            Editează
                        </SecondaryButton>
                    </Link>
                    <DangerButton @click="deletePlatform">
                        <TrashIcon class="h-4 w-4 mr-2" />
                        Șterge
                    </DangerButton>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <!-- Platform Info -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Informații Platformă</h3>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span :class="[statusColors[platform.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[platform.status] }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tip</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ typeLabels[platform.type] }}</dd>
                        </div>
                        <div v-if="platform.url">
                            <dt class="text-sm font-medium text-gray-500">URL</dt>
                            <dd class="mt-1">
                                <a :href="platform.url" target="_blank" class="text-sm text-indigo-600 hover:underline flex items-center">
                                    <GlobeAltIcon class="h-4 w-4 mr-1" />
                                    {{ platform.url }}
                                </a>
                            </dd>
                        </div>
                        <div v-if="platform.description" class="md:col-span-2 lg:col-span-3">
                            <dt class="text-sm font-medium text-gray-500">Descriere</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ platform.description }}</dd>
                        </div>
                        <div v-if="platform.notes" class="md:col-span-2 lg:col-span-3">
                            <dt class="text-sm font-medium text-gray-500">Note</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ platform.notes }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Subscriptions -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">
                        Abonamente
                        <span class="text-sm font-normal text-gray-500">({{ platform.subscriptions?.length || 0 }})</span>
                    </h3>
                    <Link :href="route('subscriptions.create')">
                        <PrimaryButton>
                            <PlusIcon class="h-4 w-4 mr-2" />
                            Adaugă Abonament
                        </PrimaryButton>
                    </Link>
                </div>
                <div class="overflow-x-auto">
                    <table v-if="platform.subscriptions?.length" class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nume</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Provider</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cost</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expirare</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="sub in platform.subscriptions" :key="sub.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ sub.name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ sub.provider }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ formatCurrency(sub.cost, sub.currency) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ formatDate(sub.end_date) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <Link :href="route('subscriptions.show', sub.id)" class="text-indigo-600 hover:text-indigo-900">
                                        Vezi
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <p v-else class="px-6 py-8 text-center text-gray-500">
                        Nu există abonamente pentru această platformă.
                    </p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
