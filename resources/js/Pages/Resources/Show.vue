<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { PencilIcon, TrashIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ resource: Object });
const formatDate = (date) => date ? new Date(date).toLocaleDateString('ro-RO') : '-';
const deleteResource = () => { if (confirm('Ești sigur?')) router.delete(route('resources.destroy', props.resource.id)); };
const conditionLabels = { new: 'Nou', good: 'Bun', fair: 'Acceptabil', poor: 'Uzat' };
const statusLabels = { available: 'Disponibil', in_use: 'În folosință', maintenance: 'Mentenanță', retired: 'Retras' };
</script>

<template>
    <Head :title="resource.name" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800">{{ resource.name }}</h2>
                    <p v-if="resource.code" class="text-gray-500">{{ resource.code }}</p>
                </div>
                <div class="flex gap-2">
                    <Link :href="route('resources.edit', resource.id)">
                        <SecondaryButton><PencilIcon class="h-4 w-4 mr-2" />Editează</SecondaryButton>
                    </Link>
                    <DangerButton @click="deleteResource"><TrashIcon class="h-4 w-4 mr-2" />Șterge</DangerButton>
                </div>
            </div>
        </template>
        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Categorie</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ resource.category?.name || '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Locație</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ resource.location || '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Cantitate</dt>
                        <dd class="mt-1 text-sm text-gray-900" :class="resource.quantity <= resource.min_quantity ? 'text-orange-600 font-bold' : ''">
                            {{ resource.quantity }} {{ resource.unit }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Cantitate Minimă</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ resource.min_quantity }} {{ resource.unit }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Stare</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ conditionLabels[resource.condition] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ statusLabels[resource.status] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Data Achiziție</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ formatDate(resource.purchase_date) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Garanție până la</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ formatDate(resource.warranty_until) }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Descriere</dt>
                        <dd class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ resource.description || '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
