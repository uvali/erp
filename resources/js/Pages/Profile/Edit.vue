<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    user: Object,
});

const profileForm = useForm({
    name: props.user.name,
    email: props.user.email,
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updateProfile = () => {
    profileForm.put(route('profile.update'));
};

const updatePassword = () => {
    passwordForm.put(route('profile.password'), {
        onSuccess: () => passwordForm.reset(),
    });
};

const roleLabels = {
    admin: 'Administrator',
    manager: 'Manager',
    member: 'Membru',
};
</script>

<template>
    <Head title="Profilul Meu" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Profilul Meu</h2>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <!-- Profile Info -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Informații Profil</h3>
                    <p class="mt-1 text-sm text-gray-500">Actualizează informațiile contului tău.</p>
                </div>
                <form @submit.prevent="updateProfile" class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel for="name" value="Nume" :required="true" />
                            <TextInput
                                id="name"
                                v-model="profileForm.name"
                                type="text"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError :message="profileForm.errors.name" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="email" value="Email" :required="true" />
                            <TextInput
                                id="email"
                                v-model="profileForm.email"
                                type="email"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError :message="profileForm.errors.email" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel value="Rol" />
                            <p class="mt-1 text-sm text-gray-900">{{ roleLabels[user.role] }}</p>
                            <p class="text-xs text-gray-500">Rolul poate fi schimbat doar de un administrator.</p>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <PrimaryButton :disabled="profileForm.processing">
                            Salvează Profil
                        </PrimaryButton>
                    </div>
                </form>
            </div>

            <!-- Change Password -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Schimbă Parola</h3>
                    <p class="mt-1 text-sm text-gray-500">Asigură-te că folosești o parolă lungă și sigură.</p>
                </div>
                <form @submit.prevent="updatePassword" class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <InputLabel for="current_password" value="Parola Curentă" :required="true" />
                            <TextInput
                                id="current_password"
                                v-model="passwordForm.current_password"
                                type="password"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError :message="passwordForm.errors.current_password" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="password" value="Parolă Nouă" :required="true" />
                            <TextInput
                                id="password"
                                v-model="passwordForm.password"
                                type="password"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError :message="passwordForm.errors.password" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="password_confirmation" value="Confirmă Parola" :required="true" />
                            <TextInput
                                id="password_confirmation"
                                v-model="passwordForm.password_confirmation"
                                type="password"
                                class="mt-1 block w-full"
                                required
                            />
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <PrimaryButton :disabled="passwordForm.processing">
                            Schimbă Parola
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
