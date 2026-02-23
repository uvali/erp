<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { PlusIcon, ListBulletIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ tasks: Object, teams: Array, categories: Array, users: Array, filters: Object });

const columns = [
    { key: 'todo', label: 'De făcut', color: 'bg-gray-200' },
    { key: 'in_progress', label: 'În progres', color: 'bg-blue-200' },
    { key: 'review', label: 'Review', color: 'bg-yellow-200' },
    { key: 'completed', label: 'Finalizată', color: 'bg-green-200' },
];

const priorityColors = { low: 'border-gray-300', medium: 'border-blue-400', high: 'border-orange-400', urgent: 'border-red-500' };

const updateStatus = (taskId, newStatus) => {
    router.patch(route('tasks.update-status', taskId), { status: newStatus }, { preserveScroll: true });
};
</script>

<template>
    <Head title="Kanban" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kanban Board</h2>
                <div class="flex gap-2">
                    <Link :href="route('tasks.index')">
                        <SecondaryButton><ListBulletIcon class="h-4 w-4 mr-2" />Listă</SecondaryButton>
                    </Link>
                    <Link :href="route('tasks.create')">
                        <PrimaryButton><PlusIcon class="h-4 w-4 mr-2" />Adaugă</PrimaryButton>
                    </Link>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div v-for="column in columns" :key="column.key" class="bg-gray-100 rounded-lg p-4 min-h-[500px]">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-medium text-gray-700">{{ column.label }}</h3>
                        <span class="bg-gray-300 text-gray-700 text-xs px-2 py-1 rounded-full">
                            {{ tasks[column.key]?.length || 0 }}
                        </span>
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="task in tasks[column.key] || []"
                            :key="task.id"
                            :class="['bg-white rounded-lg shadow p-4 border-l-4 cursor-pointer hover:shadow-md transition-shadow', priorityColors[task.priority]]"
                        >
                            <Link :href="route('tasks.show', task.id)">
                                <h4 class="font-medium text-gray-900 text-sm mb-2">{{ task.title }}</h4>
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span v-if="task.assignee">{{ task.assignee.first_name }} {{ task.assignee.last_name }}</span>
                                    <span v-else class="italic">Neatribuit</span>
                                    <span v-if="task.due_date" :class="new Date(task.due_date) < new Date() ? 'text-red-500' : ''">
                                        {{ new Date(task.due_date).toLocaleDateString('ro-RO') }}
                                    </span>
                                </div>
                            </Link>
                        </div>
                        <div v-if="!tasks[column.key]?.length" class="text-center text-gray-400 py-8 text-sm">
                            Nu există sarcini
                        </div>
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
