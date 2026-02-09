<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link } from '@inertiajs/vue3';
import { PlusIcon, CogIcon, CreditCardIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ services: Object, platforms: Array, filters: Object });

const statusLabels = { active: 'Activ', inactive: 'Inactiv', planned: 'Planificat' };
const statusColors = { active: 'bg-green-100 text-green-800', inactive: 'bg-gray-100 text-gray-800', planned: 'bg-blue-100 text-blue-800' };
const typeLabels = { internal: 'Intern', external: 'Extern', both: 'Ambele' };
</script>

<template>
    <Head title="Servicii" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Servicii și Platforme</h2>
                <div class="flex gap-2">
                    <Link :href="route('services.subscriptions')">
                        <SecondaryButton><CreditCardIcon class="h-4 w-4 mr-2" />Abonamente</SecondaryButton>
                    </Link>
                    <Link :href="route('services.create')">
                        <PrimaryButton><PlusIcon class="h-4 w-4 mr-2" />Adaugă Serviciu</PrimaryButton>
                    </Link>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <!-- Services -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Servicii</h3>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nume</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tip</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Abonamente</th>
                            <th class="relative px-6 py-3"><span class="sr-only">Acțiuni</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="service in services.data" :key="service.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ service.name }}</div>
                                <div v-if="service.description" class="text-sm text-gray-500 truncate max-w-xs">{{ service.description }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ typeLabels[service.type] }}</td>
                            <td class="px-6 py-4">
                                <span :class="[statusColors[service.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[service.status] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ service.subscriptions_count }}</td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <Link :href="route('services.show', service.id)" class="text-indigo-600 hover:text-indigo-900 mr-3">Vezi</Link>
                                <Link :href="route('services.edit', service.id)" class="text-indigo-600 hover:text-indigo-900">Editează</Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <Pagination :links="services.links" />
            </div>

            <!-- Platforms -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Platforme</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div v-for="platform in platforms" :key="platform.id" class="border rounded-lg p-4">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="font-medium text-gray-900">{{ platform.name }}</h4>
                            <span :class="[statusColors[platform.status], 'px-2 py-1 text-xs rounded-full']">{{ statusLabels[platform.status] }}</span>
                        </div>
                        <p class="text-sm text-gray-500 mb-2">{{ platform.type }}</p>
                        <a v-if="platform.url" :href="platform.url" target="_blank" class="text-sm text-indigo-600 hover:underline">{{ platform.url }}</a>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script>
import SecondaryButton from '@/Components/SecondaryButton.vue';
export default { components: { SecondaryButton } };
</script>
