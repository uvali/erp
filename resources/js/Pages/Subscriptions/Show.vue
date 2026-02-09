<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { PencilIcon, TrashIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    subscription: Object,
});

const deleteSubscription = () => {
    if (confirm('Ești sigur că vrei să ștergi acest abonament?')) {
        router.delete(route('subscriptions.destroy', props.subscription.id));
    }
};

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
</script>

<template>
    <Head :title="subscription.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ subscription.name }}</h2>
                    <p class="text-gray-500">{{ subscription.provider }}</p>
                </div>
                <div class="flex gap-2">
                    <Link :href="route('subscriptions.edit', subscription.id)">
                        <SecondaryButton>
                            <PencilIcon class="h-4 w-4 mr-2" />
                            Editează
                        </SecondaryButton>
                    </Link>
                    <DangerButton @click="deleteSubscription">
                        <TrashIcon class="h-4 w-4 mr-2" />
                        Șterge
                    </DangerButton>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <!-- Cost Card -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Cost</p>
                            <p class="text-3xl font-bold text-gray-900">
                                {{ formatCurrency(subscription.cost, subscription.currency) }}
                                <span class="text-base font-normal text-gray-500">/ {{ cycleLabels[subscription.billing_cycle].toLowerCase() }}</span>
                            </p>
                        </div>
                        <span :class="[statusColors[subscription.status], 'px-3 py-1 text-sm font-semibold rounded-full']">
                            {{ statusLabels[subscription.status] }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Info -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Detalii Abonament</h3>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Provider</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ subscription.provider }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Ciclu Facturare</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ cycleLabels[subscription.billing_cycle] }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Reînnoire Automată</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ subscription.auto_renew ? 'Da' : 'Nu' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Data Început</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ formatDate(subscription.start_date) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Data Expirare</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ formatDate(subscription.end_date) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Următoarea Facturare</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ formatDate(subscription.next_billing_date) }}</dd>
                        </div>
                        <div v-if="subscription.service">
                            <dt class="text-sm font-medium text-gray-500">Serviciu</dt>
                            <dd class="mt-1 text-sm">
                                <Link :href="route('services.show', subscription.service.id)" class="text-indigo-600 hover:underline">
                                    {{ subscription.service.name }}
                                </Link>
                            </dd>
                        </div>
                        <div v-if="subscription.platform">
                            <dt class="text-sm font-medium text-gray-500">Platformă</dt>
                            <dd class="mt-1 text-sm">
                                <Link :href="route('platforms.show', subscription.platform.id)" class="text-indigo-600 hover:underline">
                                    {{ subscription.platform.name }}
                                </Link>
                            </dd>
                        </div>
                        <div v-if="subscription.description" class="md:col-span-2 lg:col-span-3">
                            <dt class="text-sm font-medium text-gray-500">Descriere</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ subscription.description }}</dd>
                        </div>
                        <div v-if="subscription.notes" class="md:col-span-2 lg:col-span-3">
                            <dt class="text-sm font-medium text-gray-500">Note</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ subscription.notes }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
