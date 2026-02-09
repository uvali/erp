<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, Link } from '@inertiajs/vue3';
import { PencilIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ service: Object });
const statusLabels = { active: 'Activ', inactive: 'Inactiv', planned: 'Planificat' };
const typeLabels = { internal: 'Intern', external: 'Extern', both: 'Ambele' };
</script>

<template>
    <Head :title="service.name" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800">{{ service.name }}</h2>
                <Link :href="route('services.edit', service.id)">
                    <SecondaryButton><PencilIcon class="h-4 w-4 mr-2" />Editează</SecondaryButton>
                </Link>
            </div>
        </template>
        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tip</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ typeLabels[service.type] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ statusLabels[service.status] }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Descriere</dt>
                        <dd class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ service.description || '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
