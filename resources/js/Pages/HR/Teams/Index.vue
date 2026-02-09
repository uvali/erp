<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link } from '@inertiajs/vue3';
import { PlusIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ teams: Object, filters: Object });
</script>

<template>
    <Head title="Echipe" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Echipe</h2>
                <div class="flex gap-2">
                    <Link :href="route('employees.index')"><SecondaryButton>Angajați</SecondaryButton></Link>
                    <Link :href="route('teams.create')">
                        <PrimaryButton><PlusIcon class="h-4 w-4 mr-2" />Adaugă Echipă</PrimaryButton>
                    </Link>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <Link v-for="team in teams.data" :key="team.id" :href="route('teams.show', team.id)" class="bg-white shadow rounded-lg p-6 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ team.name }}</h3>
                        <span :class="[team.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800', 'px-2 py-1 text-xs rounded-full']">
                            {{ team.is_active ? 'Activ' : 'Inactiv' }}
                        </span>
                    </div>
                    <p v-if="team.description" class="text-sm text-gray-500 mb-4 line-clamp-2">{{ team.description }}</p>
                    <div class="flex items-center justify-between text-sm text-gray-500">
                        <span>{{ team.active_members_count }} membri</span>
                        <span v-if="team.leader">Lider: {{ team.leader.first_name }} {{ team.leader.last_name }}</span>
                    </div>
                </Link>
            </div>
            <Pagination :links="teams.links" />
        </div>
    </AuthenticatedLayout>
</template>

<script>
import SecondaryButton from '@/Components/SecondaryButton.vue';
export default { components: { SecondaryButton } };
</script>
