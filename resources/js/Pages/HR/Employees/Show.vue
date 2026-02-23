<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Modal from '@/Components/Modal.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { PencilIcon, TrashIcon, PlusIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ employee: Object });

const formatDate = (date) => date ? new Date(date).toLocaleDateString('ro-RO') : '-';
const deleteEmployee = () => {
    if (confirm('Ești sigur?')) router.delete(route('employees.destroy', props.employee.id));
};

const typeLabels = { employee: 'Angajat', volunteer: 'Voluntar', contractor: 'Contractor' };
const statusLabels = { active: 'Activ', inactive: 'Inactiv', on_leave: 'Concediu' };
const statusColors = { active: 'bg-green-100 text-green-800', inactive: 'bg-gray-100 text-gray-800', on_leave: 'bg-yellow-100 text-yellow-800' };

const reviewStatusColors = { draft: 'bg-gray-100 text-gray-800', acknowledged: 'bg-green-100 text-green-800' };
const reviewStatusLabels = { draft: 'Schiță', acknowledged: 'Confirmată' };

const showReviewModal = ref(false);
const editingReview = ref(null);

const reviewForm = useForm({
    period: '',
    review_date: '',
    rating: '',
    strengths: '',
    areas_for_improvement: '',
    goals: '',
    comments: '',
    status: 'draft',
});

const openCreateModal = () => {
    editingReview.value = null;
    reviewForm.reset();
    reviewForm.status = 'draft';
    showReviewModal.value = true;
};

const openEditModal = (review) => {
    editingReview.value = review;
    reviewForm.period = review.period;
    reviewForm.review_date = review.review_date ? review.review_date.substring(0, 10) : '';
    reviewForm.rating = review.rating ?? '';
    reviewForm.strengths = review.strengths ?? '';
    reviewForm.areas_for_improvement = review.areas_for_improvement ?? '';
    reviewForm.goals = review.goals ?? '';
    reviewForm.comments = review.comments ?? '';
    reviewForm.status = review.status;
    showReviewModal.value = true;
};

const closeModal = () => {
    showReviewModal.value = false;
    editingReview.value = null;
    reviewForm.reset();
};

const submitReview = () => {
    if (editingReview.value) {
        reviewForm.put(route('employees.reviews.update', [props.employee.id, editingReview.value.id]), {
            onSuccess: closeModal,
        });
    } else {
        reviewForm.post(route('employees.reviews.store', props.employee.id), {
            onSuccess: closeModal,
        });
    }
};

const deleteReview = (review) => {
    if (confirm('Ești sigur că vrei să ștergi această evaluare?')) {
        router.delete(route('employees.reviews.destroy', [props.employee.id, review.id]));
    }
};

const renderStars = (rating) => {
    if (!rating) return '-';
    return '★'.repeat(rating) + '☆'.repeat(5 - rating);
};
</script>

<template>
    <Head :title="`${employee.first_name} ${employee.last_name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="h-16 w-16 rounded-full bg-indigo-600 flex items-center justify-center text-white text-xl font-medium mr-4">
                        {{ employee.first_name?.charAt(0) }}{{ employee.last_name?.charAt(0) }}
                    </div>
                    <div>
                        <h2 class="font-semibold text-xl text-gray-800">{{ employee.first_name }} {{ employee.last_name }}</h2>
                        <p class="text-gray-500">{{ employee.position }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Link :href="route('employees.edit', employee.id)">
                        <SecondaryButton><PencilIcon class="h-4 w-4 mr-2" />Editează</SecondaryButton>
                    </Link>
                    <DangerButton @click="deleteEmployee"><TrashIcon class="h-4 w-4 mr-2" />Șterge</DangerButton>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informații Personale</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ employee.email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Telefon</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ employee.phone || '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tip</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ typeLabels[employee.type] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1"><span :class="[statusColors[employee.status], 'px-2 py-1 text-xs font-semibold rounded-full']">{{ statusLabels[employee.status] }}</span></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Echipă</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ employee.primary_team?.name || '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Data Angajării</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ formatDate(employee.hire_date) }}</dd>
                    </div>
                </dl>
            </div>

            <div v-if="employee.teams?.length" class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Echipe</h3>
                <div class="space-y-2">
                    <Link v-for="team in employee.teams" :key="team.id" :href="route('teams.show', team.id)" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                        <span class="font-medium">{{ team.name }}</span>
                        <span v-if="team.pivot?.role" class="text-gray-500 ml-2">- {{ team.pivot.role }}</span>
                    </Link>
                </div>
            </div>

            <!-- Performance Reviews -->
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Evaluări de Performanță</h3>
                    <PrimaryButton @click="openCreateModal">
                        <PlusIcon class="h-4 w-4 mr-2" />Adaugă Evaluare
                    </PrimaryButton>
                </div>

                <div v-if="employee.performance_reviews?.length">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Perioadă</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dată</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rating</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Evaluator</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="review in employee.performance_reviews" :key="review.id">
                                <td class="px-4 py-3 text-sm text-gray-900">{{ review.period }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ formatDate(review.review_date) }}</td>
                                <td class="px-4 py-3 text-sm text-yellow-500">{{ renderStars(review.rating) }}</td>
                                <td class="px-4 py-3">
                                    <span :class="[reviewStatusColors[review.status], 'px-2 py-1 text-xs font-semibold rounded-full']">
                                        {{ reviewStatusLabels[review.status] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ review.reviewer?.name || '-' }}</td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <button @click="openEditModal(review)" class="text-indigo-600 hover:text-indigo-900 text-sm">Editează</button>
                                    <button @click="deleteReview(review)" class="text-red-600 hover:text-red-900 text-sm">Șterge</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-else class="text-gray-500 text-center py-4">Nu există evaluări de performanță.</p>
            </div>
        </div>

        <!-- Review Modal -->
        <Modal :show="showReviewModal" @close="closeModal" max-width="2xl">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">
                    {{ editingReview ? 'Editează Evaluare' : 'Adaugă Evaluare' }}
                </h3>
                <form @submit.prevent="submitReview" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Perioadă *</label>
                            <input v-model="reviewForm.period" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                            <p v-if="reviewForm.errors.period" class="mt-1 text-sm text-red-600">{{ reviewForm.errors.period }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Dată Evaluare *</label>
                            <input v-model="reviewForm.review_date" type="date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                            <p v-if="reviewForm.errors.review_date" class="mt-1 text-sm text-red-600">{{ reviewForm.errors.review_date }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Rating (1-5)</label>
                            <select v-model="reviewForm.rating" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Fără rating</option>
                                <option value="1">1 - Nesatisfăcător</option>
                                <option value="2">2 - Sub așteptări</option>
                                <option value="3">3 - Satisfăcător</option>
                                <option value="4">4 - Peste așteptări</option>
                                <option value="5">5 - Excelent</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status *</label>
                            <select v-model="reviewForm.status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="draft">Schiță</option>
                                <option value="acknowledged">Confirmată</option>
                            </select>
                            <p v-if="reviewForm.errors.status" class="mt-1 text-sm text-red-600">{{ reviewForm.errors.status }}</p>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Puncte Forte</label>
                        <textarea v-model="reviewForm.strengths" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Zone de Îmbunătățit</label>
                        <textarea v-model="reviewForm.areas_for_improvement" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Obiective</label>
                        <textarea v-model="reviewForm.goals" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Comentarii</label>
                        <textarea v-model="reviewForm.comments" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div class="flex justify-end gap-3">
                        <SecondaryButton type="button" @click="closeModal">Anulează</SecondaryButton>
                        <PrimaryButton type="submit" :disabled="reviewForm.processing">
                            {{ editingReview ? 'Salvează' : 'Adaugă' }}
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
