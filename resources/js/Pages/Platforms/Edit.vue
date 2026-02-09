<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    platform: Object,
});

const form = useForm({
    name: props.platform.name,
    type: props.platform.type,
    url: props.platform.url || '',
    description: props.platform.description || '',
    status: props.platform.status,
    notes: props.platform.notes || '',
});

const submit = () => {
    form.put(route('platforms.update', props.platform.id));
};
</script>

<template>
    <Head :title="`Editare ${platform.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editare: {{ platform.name }}</h2>
        </template>

        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg">
                <form @submit.prevent="submit" class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel for="name" value="Nume" :required="true" />
                            <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.name" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="type" value="Tip" :required="true" />
                            <select id="type" v-model="form.type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="website">Website</option>
                                <option value="social_media">Social Media</option>
                                <option value="application">Aplicație</option>
                                <option value="other">Altele</option>
                            </select>
                            <InputError :message="form.errors.type" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="url" value="URL" />
                            <TextInput id="url" v-model="form.url" type="url" class="mt-1 block w-full" placeholder="https://" />
                            <InputError :message="form.errors.url" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="status" value="Status" :required="true" />
                            <select id="status" v-model="form.status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="active">Activ</option>
                                <option value="inactive">Inactiv</option>
                                <option value="maintenance">Mentenanță</option>
                            </select>
                            <InputError :message="form.errors.status" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <InputLabel for="description" value="Descriere" />
                            <textarea id="description" v-model="form.description" rows="2" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                            <InputError :message="form.errors.description" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <InputLabel for="notes" value="Note" />
                            <textarea id="notes" v-model="form.notes" rows="2" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                            <InputError :message="form.errors.notes" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t">
                        <Link :href="route('platforms.show', platform.id)">
                            <SecondaryButton type="button">Anulează</SecondaryButton>
                        </Link>
                        <PrimaryButton :disabled="form.processing">Salvează</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
