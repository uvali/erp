<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import { PencilIcon, TrashIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ task: Object, categories: Array, users: Array });

const formatDate = (date) => date ? new Date(date).toLocaleDateString('ro-RO') : '-';
const formatDateTime = (date) => date ? new Date(date).toLocaleString('ro-RO') : '-';

const deleteTask = () => {
    if (confirm('Ești sigur că vrei să ștergi această sarcină?')) {
        router.delete(route('tasks.destroy', props.task.id));
    }
};

const commentForm = useForm({ content: '' });
const submitComment = () => {
    commentForm.post(route('tasks.comments.store', props.task.id), {
        onSuccess: () => commentForm.reset(),
    });
};

const timeForm = useForm({
    started_at: '',
    ended_at: '',
    description: '',
});

const submitTimeEntry = () => {
    timeForm.post(route('tasks.time-entries.store', props.task.id), {
        onSuccess: () => timeForm.reset(),
    });
};

const deleteTimeEntry = (entry) => {
    if (confirm('Ștergi această înregistrare de timp?')) {
        router.delete(route('tasks.time-entries.destroy', [props.task.id, entry.id]));
    }
};

const formatDuration = (minutes) => {
    if (!minutes) return '0m';
    const h = Math.floor(minutes / 60);
    const m = minutes % 60;
    if (h === 0) return `${m}m`;
    if (m === 0) return `${h}h`;
    return `${h}h ${m}m`;
};

const totalMinutes = computed(() => {
    return (props.task.time_entries || []).reduce((sum, e) => sum + (e.duration_minutes || 0), 0);
});

const priorityLabels = { low: 'Scăzută', medium: 'Medie', high: 'Ridicată', urgent: 'Urgentă' };
const priorityColors = { low: 'bg-gray-100 text-gray-800', medium: 'bg-blue-100 text-blue-800', high: 'bg-orange-100 text-orange-800', urgent: 'bg-red-100 text-red-800' };
const statusLabels = { todo: 'De făcut', in_progress: 'În progres', review: 'Review', completed: 'Finalizată', cancelled: 'Anulată' };
const statusColors = { todo: 'bg-gray-100 text-gray-800', in_progress: 'bg-blue-100 text-blue-800', review: 'bg-yellow-100 text-yellow-800', completed: 'bg-green-100 text-green-800', cancelled: 'bg-red-100 text-red-800' };
</script>

<template>
    <Head :title="task.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div v-if="task.category" :class="['w-4 h-4 rounded-full mr-3']" :style="{ backgroundColor: task.category.color }"></div>
                    <div>
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ task.title }}</h2>
                        <p class="text-gray-500">{{ task.category?.name }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Link :href="route('tasks.edit', task.id)">
                        <SecondaryButton><PencilIcon class="h-4 w-4 mr-2" />Editează</SecondaryButton>
                    </Link>
                    <DangerButton @click="deleteTask"><TrashIcon class="h-4 w-4 mr-2" />Șterge</DangerButton>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Info -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white shadow rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Descriere</h3>
                        <p class="text-gray-700 whitespace-pre-wrap">{{ task.description || 'Fără descriere.' }}</p>
                    </div>

                    <!-- Comments -->
                    <div class="bg-white shadow rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Comentarii</h3>
                        <div class="space-y-4 mb-6">
                            <div v-for="comment in task.comments" :key="comment.id" class="flex space-x-3">
                                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-medium">
                                    {{ comment.user?.name?.charAt(0) }}
                                </div>
                                <div class="flex-1 bg-gray-50 rounded-lg p-3">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-medium text-gray-900">{{ comment.user?.name }}</p>
                                        <p class="text-xs text-gray-500">{{ formatDateTime(comment.created_at) }}</p>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-700">{{ comment.content }}</p>
                                </div>
                            </div>
                            <p v-if="!task.comments?.length" class="text-gray-500 text-center py-4">Nu există comentarii.</p>
                        </div>
                        <form @submit.prevent="submitComment" class="flex gap-3">
                            <textarea v-model="commentForm.content" rows="2" class="flex-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Adaugă un comentariu..."></textarea>
                            <PrimaryButton :disabled="commentForm.processing || !commentForm.content">Trimite</PrimaryButton>
                        </form>
                    </div>

                    <!-- Time Entries -->
                    <div class="bg-white shadow rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Timp Înregistrat</h3>

                        <div v-if="task.time_entries?.length" class="mb-4 overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Utilizator</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Start</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Sfârșit</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Durată</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Descriere</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr v-for="entry in task.time_entries" :key="entry.id">
                                        <td class="px-3 py-2 text-sm text-gray-900">{{ entry.user?.name || '-' }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-900">{{ formatDateTime(entry.started_at) }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-900">{{ formatDateTime(entry.ended_at) }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-900">{{ formatDuration(entry.duration_minutes) }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-500">{{ entry.description || '-' }}</td>
                                        <td class="px-3 py-2 text-right">
                                            <button @click="deleteTimeEntry(entry)" class="text-red-600 hover:text-red-900 text-sm">Șterge</button>
                                        </td>
                                    </tr>
                                    <tr class="bg-gray-50 font-medium">
                                        <td colspan="3" class="px-3 py-2 text-sm text-gray-700">Total</td>
                                        <td class="px-3 py-2 text-sm text-gray-900">{{ formatDuration(totalMinutes) }}</td>
                                        <td colspan="2"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p v-else class="text-gray-500 text-center py-2 mb-4">Nu există timp înregistrat.</p>

                        <form @submit.prevent="submitTimeEntry" class="border-t pt-4 space-y-3">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Start *</label>
                                    <input v-model="timeForm.started_at" type="datetime-local" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" />
                                    <p v-if="timeForm.errors.started_at" class="mt-1 text-xs text-red-600">{{ timeForm.errors.started_at }}</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Sfârșit *</label>
                                    <input v-model="timeForm.ended_at" type="datetime-local" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" />
                                    <p v-if="timeForm.errors.ended_at" class="mt-1 text-xs text-red-600">{{ timeForm.errors.ended_at }}</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <input v-model="timeForm.description" type="text" class="flex-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="Descriere (opțional)" />
                                <PrimaryButton type="submit" :disabled="timeForm.processing || !timeForm.started_at || !timeForm.ended_at">Adaugă</PrimaryButton>
                            </div>
                        </form>
                    </div>

                    <!-- Subtasks -->
                    <div v-if="task.subtasks?.length" class="bg-white shadow rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Subsarcini</h3>
                        <div class="space-y-2">
                            <Link v-for="subtask in task.subtasks" :key="subtask.id" :href="route('tasks.show', subtask.id)" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium">{{ subtask.title }}</span>
                                    <span :class="[statusColors[subtask.status], 'px-2 text-xs rounded-full']">{{ statusLabels[subtask.status] }}</span>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <div class="bg-white shadow rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Detalii</h3>
                        <dl class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1"><span :class="[statusColors[task.status], 'px-2 py-1 text-xs font-semibold rounded-full']">{{ statusLabels[task.status] }}</span></dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Prioritate</dt>
                                <dd class="mt-1"><span :class="[priorityColors[task.priority], 'px-2 py-1 text-xs font-semibold rounded-full']">{{ priorityLabels[task.priority] }}</span></dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Atribuit</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ task.assignee ? (task.assignee.first_name + ' ' + task.assignee.last_name) : 'Neatribuit' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Echipă</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ task.team?.name || '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Data Start</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatDate(task.start_date) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Termen</dt>
                                <dd class="mt-1 text-sm" :class="task.due_date && new Date(task.due_date) < new Date() && task.status !== 'completed' ? 'text-red-600 font-medium' : 'text-gray-900'">
                                    {{ formatDate(task.due_date) }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Ore Estimate</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ task.estimated_hours || '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Creat de</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ task.creator?.name }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
