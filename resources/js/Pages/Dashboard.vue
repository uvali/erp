<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    UserGroupIcon,
    CurrencyDollarIcon,
    ClipboardDocumentListIcon,
    UsersIcon,
    FolderIcon,
    ExclamationTriangleIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
    stats: Object,
    recentTasks: Array,
    upcomingTasks: Array,
    recentContributions: Array,
});

const formatCurrency = (amount, currency = 'RON') => {
    return new Intl.NumberFormat('ro-RO', {
        style: 'currency',
        currency: currency,
    }).format(amount || 0);
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('ro-RO');
};

const priorityColors = {
    low: 'bg-gray-100 text-gray-800',
    medium: 'bg-blue-100 text-blue-800',
    high: 'bg-orange-100 text-orange-800',
    urgent: 'bg-red-100 text-red-800',
};

const statusColors = {
    todo: 'bg-gray-100 text-gray-800',
    in_progress: 'bg-blue-100 text-blue-800',
    review: 'bg-yellow-100 text-yellow-800',
    completed: 'bg-green-100 text-green-800',
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
        </template>

        <div class="px-4 sm:px-0">
            <!-- Stats -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Sponsors Card -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <UserGroupIcon class="h-6 w-6 text-gray-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Sponsori</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">{{ stats.sponsors.total }}</div>
                                        <div class="ml-2 text-sm text-gray-500">
                                            ({{ stats.sponsors.active }} activi)
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-5 py-3">
                        <Link :href="route('sponsors.index')" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                            Vezi toți sponsorii
                        </Link>
                    </div>
                </div>

                <!-- Contributions Card -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <CurrencyDollarIcon class="h-6 w-6 text-gray-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Contribuții primite</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">
                                            {{ formatCurrency(stats.contributions.total_amount) }}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-5 py-3">
                        <Link :href="route('contributions.index')" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                            Vezi contribuțiile
                        </Link>
                    </div>
                </div>

                <!-- Tasks Card -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <ClipboardDocumentListIcon class="h-6 w-6 text-gray-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Sarcini</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">{{ stats.tasks.in_progress }}</div>
                                        <div class="ml-2 text-sm text-gray-500">în progres</div>
                                        <div v-if="stats.tasks.overdue > 0" class="ml-2 flex items-center text-sm text-red-600">
                                            <ExclamationTriangleIcon class="h-4 w-4 mr-1" />
                                            {{ stats.tasks.overdue }} întârziate
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-5 py-3">
                        <Link :href="route('tasks.index')" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                            Vezi sarcinile
                        </Link>
                    </div>
                </div>

                <!-- Employees Card -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <UsersIcon class="h-6 w-6 text-gray-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Angajați</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">{{ stats.employees.total }}</div>
                                        <div class="ml-2 text-sm text-gray-500">
                                            ({{ stats.employees.active }} activi)
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-5 py-3">
                        <Link :href="route('employees.index')" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                            Vezi angajații
                        </Link>
                    </div>
                </div>

                <!-- Resources Card -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <FolderIcon class="h-6 w-6 text-gray-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Resurse</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">{{ stats.resources.total }}</div>
                                        <div v-if="stats.resources.low_stock > 0" class="ml-2 flex items-center text-sm text-orange-600">
                                            <ExclamationTriangleIcon class="h-4 w-4 mr-1" />
                                            {{ stats.resources.low_stock }} stoc redus
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-5 py-3">
                        <Link :href="route('resources.index')" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                            Vezi resursele
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Upcoming Tasks -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Sarcini apropiate</h3>
                    </div>
                    <ul role="list" class="divide-y divide-gray-200">
                        <li v-for="task in upcomingTasks" :key="task.id" class="px-4 py-4 sm:px-6">
                            <Link :href="route('tasks.show', task.id)" class="block hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-indigo-600 truncate">{{ task.title }}</p>
                                    <div class="ml-2 flex-shrink-0">
                                        <span :class="[priorityColors[task.priority], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                            {{ task.priority }}
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-2 sm:flex sm:justify-between">
                                    <div class="sm:flex">
                                        <p class="flex items-center text-sm text-gray-500">
                                            {{ task.assignee ? (task.assignee.first_name + ' ' + task.assignee.last_name) : 'Neatribuit' }}
                                        </p>
                                    </div>
                                    <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                        <p>Termen: {{ formatDate(task.due_date) }}</p>
                                    </div>
                                </div>
                            </Link>
                        </li>
                        <li v-if="upcomingTasks.length === 0" class="px-4 py-4 sm:px-6 text-center text-gray-500">
                            Nu există sarcini apropiate
                        </li>
                    </ul>
                </div>

                <!-- Recent Contributions -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Contribuții recente</h3>
                    </div>
                    <ul role="list" class="divide-y divide-gray-200">
                        <li v-for="contribution in recentContributions" :key="contribution.id" class="px-4 py-4 sm:px-6">
                            <Link :href="route('contributions.show', contribution.id)" class="block hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900 truncate">
                                        {{ contribution.sponsor?.name || 'Anonim' }}
                                    </p>
                                    <div class="ml-2 flex-shrink-0">
                                        <span class="text-sm font-semibold text-green-600">
                                            {{ formatCurrency(contribution.amount, contribution.currency) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-2 sm:flex sm:justify-between">
                                    <div class="sm:flex flex-col gap-0.5">
                                        <p class="text-sm text-gray-500">
                                            {{ contribution.contribution_type?.name }}
                                        </p>
                                        <p v-if="contribution.contribution_type?.category === 'non_financial' && contribution.description" class="text-sm text-gray-700 italic">
                                            {{ contribution.description }}
                                        </p>
                                    </div>
                                    <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                        <p>{{ formatDate(contribution.contribution_date) }}</p>
                                    </div>
                                </div>
                            </Link>
                        </li>
                        <li v-if="recentContributions.length === 0" class="px-4 py-4 sm:px-6 text-center text-gray-500">
                            Nu există contribuții recente
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
