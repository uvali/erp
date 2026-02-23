<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    sponsor: Object,
    supporterTypes: Array,
});

const form = useForm({
    name: props.sponsor.name,
    company_name: props.sponsor.company_name || '',
    supporter_type_id: props.sponsor.supporter_type_id,
    email: props.sponsor.email || '',
    phone: props.sponsor.phone || '',
    website: props.sponsor.website || '',
    address: props.sponsor.address || '',
    fiscal_code: props.sponsor.fiscal_code || '',
    registration_number: props.sponsor.registration_number || '',
    notes: props.sponsor.notes || '',
    partnership_start: props.sponsor.partnership_start ? props.sponsor.partnership_start.substring(0, 10) : '',
    partnership_end: props.sponsor.partnership_end ? props.sponsor.partnership_end.substring(0, 10) : '',
    status: props.sponsor.status,
});

const submit = () => {
    form.put(route('sponsors.update', props.sponsor.id));
};
</script>

<template>
    <Head :title="`Editează ${sponsor.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editează Sponsor</h2>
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
                            <InputLabel for="company_name" value="Denumire Companie" />
                            <TextInput id="company_name" v-model="form.company_name" type="text" class="mt-1 block w-full" />
                            <InputError :message="form.errors.company_name" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="supporter_type_id" value="Tip Susținător" :required="true" />
                            <select
                                id="supporter_type_id"
                                v-model="form.supporter_type_id"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                required
                            >
                                <option value="">Selectează tipul</option>
                                <option v-for="type in supporterTypes" :key="type.id" :value="type.id">
                                    {{ type.name }}
                                </option>
                            </select>
                            <InputError :message="form.errors.supporter_type_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="status" value="Status" :required="true" />
                            <select
                                id="status"
                                v-model="form.status"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            >
                                <option value="active">Activ</option>
                                <option value="inactive">Inactiv</option>
                                <option value="pending">În așteptare</option>
                            </select>
                            <InputError :message="form.errors.status" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="email" value="Email" />
                            <TextInput id="email" v-model="form.email" type="email" class="mt-1 block w-full" />
                            <InputError :message="form.errors.email" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="phone" value="Telefon" />
                            <TextInput id="phone" v-model="form.phone" type="text" class="mt-1 block w-full" />
                            <InputError :message="form.errors.phone" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="website" value="Website" />
                            <TextInput id="website" v-model="form.website" type="url" class="mt-1 block w-full" />
                            <InputError :message="form.errors.website" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="fiscal_code" value="Cod Fiscal" />
                            <TextInput id="fiscal_code" v-model="form.fiscal_code" type="text" class="mt-1 block w-full" />
                            <InputError :message="form.errors.fiscal_code" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="partnership_start" value="Început Parteneriat" />
                            <TextInput id="partnership_start" v-model="form.partnership_start" type="date" class="mt-1 block w-full" />
                            <InputError :message="form.errors.partnership_start" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="partnership_end" value="Sfârșit Parteneriat" />
                            <TextInput id="partnership_end" v-model="form.partnership_end" type="date" class="mt-1 block w-full" />
                            <InputError :message="form.errors.partnership_end" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <InputLabel for="address" value="Adresă" />
                            <textarea
                                id="address"
                                v-model="form.address"
                                rows="2"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            ></textarea>
                            <InputError :message="form.errors.address" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <InputLabel for="notes" value="Note" />
                            <textarea
                                id="notes"
                                v-model="form.notes"
                                rows="3"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            ></textarea>
                            <InputError :message="form.errors.notes" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t">
                        <Link :href="route('sponsors.index')">
                            <SecondaryButton type="button">Anulează</SecondaryButton>
                        </Link>
                        <PrimaryButton :disabled="form.processing">Salvează</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
