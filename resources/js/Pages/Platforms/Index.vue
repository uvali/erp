<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import {
    PlusIcon,
    MagnifyingGlassIcon,
    PencilIcon,
    TrashIcon,
    GlobeAltIcon,
    DevicePhoneMobileIcon,
    ChatBubbleLeftRightIcon,
    CubeIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
    platforms: Object,
    filters: Object,
});

const search = ref(props.filters.search || '');
const type = ref(props.filters.type || '');
const status = ref(props.filters.status || '');

watch([search, type, status], ([s, t, st]) => {
    router.get(route('platforms.index'), {
        search: s || undefined,
        type: t || undefined,
        status: st || undefined,
    }, { preserveState: true, replace: true });
});

const deletePlatform = (platform) => {
    if (confirm(`Ești sigur că vrei să ștergi platforma "${platform.name}"?`)) {
        router.delete(route('platforms.destroy', platform.id));
    }
};

const typeLabels = {
    website: 'Website',
    social_media: 'Social Media',
    application: 'Aplicație',
    other: 'Altele',
};

const typeIcons = {
    website: GlobeAltIcon,
    social_media: ChatBubbleLeftRightIcon,
    application: DevicePhoneMobileIcon,
    other: CubeIcon,
};

const statusLabels = {
    active: 'Activ',
    inactive: 'Inactiv',
    maintenance: 'Mentenanță',
};

const statusColors = {
    active: 'bg-green-100 text-green-800',
    inactive: 'bg-gray-100 text-gray-800',
    maintenance: 'bg-yellow-100 text-yellow-800',
};
</script>

<template>
    <Head title="Platforme" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Platforme</h2>
                <Link :href="route('platforms.create')">
                    <PrimaryButton>
                        <PlusIcon class="h-4 w-4 mr-2" />
                        Adaugă Platformă
                    </PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <!-- Filters -->
            <div class="bg-white shadow rounded-lg p-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="relative md:col-span-2">
                        <MagnifyingGlassIcon class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
                        <TextInput
                            v-model="search"
                            type="text"
                            placeholder="Caută după nume sau URL..."
                            class="pl-10 w-full"
                        />
                    </div>
                    <div>
                        <select v-model="type" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Toate tipurile</option>
                            <option value="website">Website</option>
                            <option value="social_media">Social Media</option>
                            <option value="application">Aplicație</option>
                            <option value="other">Altele</option>
                        </select>
                    </div>
                    <div>
                        <select v-model="status" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Toate statusurile</option>
                            <option value="active">Activ</option>
                            <option value="inactive">Inactiv</option>
                            <option value="maintenance">Mentenanță</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="platform in platforms.data"
                    :key="platform.id"
                    class="bg-white shadow rounded-lg overflow-hidden hover:shadow-md transition-shadow"
                >
                    <div class="p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-lg bg-indigo-100 flex items-center justify-center">
                                    <component :is="typeIcons[platform.type]" class="h-6 w-6 text-indigo-600" />
                                </div>
                                <div class="ml-3">
                                    <Link :href="route('platforms.show', platform.id)" class="text-lg font-medium text-gray-900 hover:text-indigo-600">
                                        {{ platform.name }}
                                    </Link>
                                    <p class="text-sm text-gray-500">{{ typeLabels[platform.type] }}</p>
                                </div>
                            </div>
                            <span :class="[statusColors[platform.status], 'px-2 py-1 text-xs font-semibold rounded-full']">
                                {{ statusLabels[platform.status] }}
                            </span>
                        </div>

                        <p v-if="platform.description" class="mt-4 text-sm text-gray-600 line-clamp-2">
                            {{ platform.description }}
                        </p>

                        <a
                            v-if="platform.url"
                            :href="platform.url"
                            target="_blank"
                            class="mt-3 inline-flex items-center text-sm text-indigo-600 hover:underline"
                        >
                            <GlobeAltIcon class="h-4 w-4 mr-1" />
                            {{ platform.url }}
                        </a>

                        <div class="mt-4 pt-4 border-t flex items-center justify-between">
                            <span class="text-sm text-gray-500">
                                {{ platform.subscriptions_count }} abonamente
                            </span>
                            <div class="flex gap-2">
                                <Link :href="route('platforms.edit', platform.id)">
                                    <SecondaryButton class="!p-2">
                                        <PencilIcon class="h-4 w-4" />
                                    </SecondaryButton>
                                </Link>
                                <button
                                    @click="deletePlatform(platform)"
                                    class="p-2 text-red-600 hover:bg-red-50 rounded-md"
                                >
                                    <TrashIcon class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="platforms.data.length === 0" class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
                Nu există platforme.
            </div>

            <Pagination :links="platforms.links" />
        </div>
    </AuthenticatedLayout>
</template>
