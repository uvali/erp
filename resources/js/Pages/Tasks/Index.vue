<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { MagnifyingGlassIcon, PlusIcon, Squares2X2Icon, TagIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    tasks: Object,
    categories: Array,
    teams: Array,
    users: Array,
    filters: Object,
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const priority = ref(props.filters.priority || '');

watch([search, status, priority], () => {
    router.get(route('tasks.index'), {
        search: search.value,
        status: status.value,
        priority: priority.value,
    }, { preserveState: true, replace: true });
}, { debounce: 300 });

const formatDate = (date) => date ? new Date(date).toLocaleDateString('ro-RO') : '-';

const priorityLabels = { low: 'Scăzută', medium: 'Medie', high: 'Ridicată', urgent: 'Urgentă' };
const priorityColors = {
    low: 'bg-gray-100 text-gray-800',
    medium: 'bg-blue-100 text-blue-800',
    high: 'bg-orange-100 text-orange-800',
    urgent: 'bg-red-100 text-red-800',
};

const statusLabels = { todo: 'De făcut', in_progress: 'În progres', review: 'Review', completed: 'Finalizată', cancelled: 'Anulată' };
const statusColors = {
    todo: 'bg-gray-100 text-gray-800',
    in_progress: 'bg-blue-100 text-blue-800',
    review: 'bg-yellow-100 text-yellow-800',
    completed: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800',
};
</script>

<template>
    <Head title="Sarcini" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sarcini</h2>
                <div class="flex gap-2">
                    <Link :href="route('tasks.categories')">
                        <SecondaryButton><TagIcon class="h-4 w-4 mr-2" />Categorii</SecondaryButton>
                    </Link>
                    <Link :href="route('tasks.kanban')">
                        <SecondaryButton><Squares2X2Icon class="h-4 w-4 mr-2" />Kanban</SecondaryButton>
                    </Link>
                    <Link :href="route('tasks.create')">
                        <PrimaryButton><PlusIcon class="h-4 w-4 mr-2" />Adaugă Sarcină</PrimaryButton>
                    </Link>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0">
            <!-- Filters -->
            <div class="bg-white shadow rounded-lg mb-6 p-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="relative">
                        <MagnifyingGlassIcon class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
                        <TextInput v-model="search" type="text" placeholder="Caută sarcini..." class="pl-10" />
                    </div>
                    <select v-model="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toate statusurile</option>
                        <option value="todo">De făcut</option>
                        <option value="in_progress">În progres</option>
                        <option value="review">Review</option>
                        <option value="completed">Finalizată</option>
                    </select>
                    <select v-model="priority" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toate prioritățile</option>
                        <option value="low">Scăzută</option>
                        <option value="medium">Medie</option>
                        <option value="high">Ridicată</option>
                        <option value="urgent">Urgentă</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sarcină</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Atribuit</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prioritate</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Termen</th>
                            <th class="relative px-6 py-3"><span class="sr-only">Acțiuni</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="task in tasks.data" :key="task.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div :class="['w-3 h-3 rounded-full mr-3', task.category?.color ? '' : 'bg-gray-300']" :style="{ backgroundColor: task.category?.color }"></div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ task.title }}</div>
                                        <div v-if="task.category" class="text-xs text-gray-500">{{ task.category.name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ task.assignee ? (task.assignee.first_name + ' ' + task.assignee.last_name) : 'Neatribuit' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="[priorityColors[task.priority], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ priorityLabels[task.priority] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="[statusColors[task.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[task.status] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" :class="task.due_date && new Date(task.due_date) < new Date() && task.status !== 'completed' ? 'text-red-600 font-medium' : 'text-gray-500'">
                                {{ formatDate(task.due_date) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <Link :href="route('tasks.show', task.id)" class="text-indigo-600 hover:text-indigo-900 mr-3">Vezi</Link>
                                <Link :href="route('tasks.edit', task.id)" class="text-indigo-600 hover:text-indigo-900">Editează</Link>
                            </td>
                        </tr>
                        <tr v-if="tasks.data.length === 0">
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Nu există sarcini.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <Pagination :links="tasks.links" />
        </div>
    </AuthenticatedLayout>
</template>

<script>
import SecondaryButton from '@/Components/SecondaryButton.vue';
export default { components: { SecondaryButton } };
</script>
