<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    contract: Object,
    sponsors: Array,
});

const form = useForm({
    _method: 'PUT',
    sponsor_id: props.contract.sponsor_id,
    contract_number: props.contract.contract_number,
    title: props.contract.title,
    type: props.contract.type,
    total_value: props.contract.total_value,
    currency: props.contract.currency,
    start_date: props.contract.start_date?.split('T')[0],
    end_date: props.contract.end_date?.split('T')[0] || '',
    payment_schedule: props.contract.payment_schedule,
    installments: props.contract.installments,
    status: props.contract.status,
    signed_date: props.contract.signed_date?.split('T')[0] || '',
    signed_by: props.contract.signed_by || '',
    notes: props.contract.notes || '',
    document: null,
});

const submit = () => {
    form.post(route('contracts.update', props.contract.id), {
        forceFormData: true,
    });
};

const typeOptions = [
    { value: 'sponsorship', label: 'Sponsorizare' },
    { value: 'donation', label: 'Donație' },
];

const statusOptions = [
    { value: 'draft', label: 'Ciornă' },
    { value: 'pending_signature', label: 'Așteptare semnătură' },
    { value: 'active', label: 'Activ' },
    { value: 'completed', label: 'Finalizat' },
    { value: 'cancelled', label: 'Anulat' },
    { value: 'expired', label: 'Expirat' },
];

const paymentOptions = [
    { value: 'one_time', label: 'Plată unică' },
    { value: 'monthly', label: 'Lunar' },
    { value: 'quarterly', label: 'Trimestrial' },
    { value: 'yearly', label: 'Anual' },
    { value: 'custom', label: 'Personalizat' },
];
</script>

<template>
    <Head :title="`Editare ${contract.contract_number}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editare Contract: {{ contract.contract_number }}
            </h2>
        </template>

        <div class="px-4 sm:px-0">
            <form @submit.prevent="submit" class="space-y-6" enctype="multipart/form-data">
                <!-- Basic Info -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Informații Contract</h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="sponsor_id" value="Sponsor *" />
                                <select
                                    id="sponsor_id"
                                    v-model="form.sponsor_id"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    required
                                >
                                    <option value="">Selectează sponsor</option>
                                    <option v-for="sponsor in sponsors" :key="sponsor.id" :value="sponsor.id">
                                        {{ sponsor.name }} {{ sponsor.company_name ? `(${sponsor.company_name})` : '' }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.sponsor_id" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="contract_number" value="Număr Contract *" />
                                <TextInput
                                    id="contract_number"
                                    v-model="form.contract_number"
                                    type="text"
                                    class="mt-1 block w-full"
                                    required
                                />
                                <InputError :message="form.errors.contract_number" class="mt-2" />
                            </div>

                            <div class="md:col-span-2">
                                <InputLabel for="title" value="Titlu Contract *" />
                                <TextInput
                                    id="title"
                                    v-model="form.title"
                                    type="text"
                                    class="mt-1 block w-full"
                                    required
                                />
                                <InputError :message="form.errors.title" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="type" value="Tip Contract *" />
                                <select
                                    id="type"
                                    v-model="form.type"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    required
                                >
                                    <option v-for="option in typeOptions" :key="option.value" :value="option.value">
                                        {{ option.label }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.type" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="status" value="Status *" />
                                <select
                                    id="status"
                                    v-model="form.status"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    required
                                >
                                    <option v-for="option in statusOptions" :key="option.value" :value="option.value">
                                        {{ option.label }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.status" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financial Info -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Informații Financiare</h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <InputLabel for="total_value" value="Valoare Totală" />
                                <TextInput
                                    id="total_value"
                                    v-model="form.total_value"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="form.errors.total_value" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="currency" value="Monedă *" />
                                <select
                                    id="currency"
                                    v-model="form.currency"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    required
                                >
                                    <option value="RON">RON</option>
                                    <option value="EUR">EUR</option>
                                    <option value="USD">USD</option>
                                </select>
                                <InputError :message="form.errors.currency" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="payment_schedule" value="Program Plată *" />
                                <select
                                    id="payment_schedule"
                                    v-model="form.payment_schedule"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    required
                                >
                                    <option v-for="option in paymentOptions" :key="option.value" :value="option.value">
                                        {{ option.label }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.payment_schedule" class="mt-2" />
                            </div>

                            <div v-if="form.payment_schedule !== 'one_time'">
                                <InputLabel for="installments" value="Număr Rate" />
                                <TextInput
                                    id="installments"
                                    v-model="form.installments"
                                    type="number"
                                    min="1"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="form.errors.installments" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Period -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Perioadă și Semnare</h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="start_date" value="Data Început *" />
                                <TextInput
                                    id="start_date"
                                    v-model="form.start_date"
                                    type="date"
                                    class="mt-1 block w-full"
                                    required
                                />
                                <InputError :message="form.errors.start_date" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="end_date" value="Data Sfârșit" />
                                <TextInput
                                    id="end_date"
                                    v-model="form.end_date"
                                    type="date"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="form.errors.end_date" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="signed_date" value="Data Semnării" />
                                <TextInput
                                    id="signed_date"
                                    v-model="form.signed_date"
                                    type="date"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="form.errors.signed_date" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="signed_by" value="Semnat de" />
                                <TextInput
                                    id="signed_by"
                                    v-model="form.signed_by"
                                    type="text"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="form.errors.signed_by" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Document & Notes -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Document și Note</h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="document" value="Document Contract (PDF)" />
                                <div v-if="contract.document_path" class="mb-2">
                                    <a
                                        :href="`/storage/${contract.document_path}`"
                                        target="_blank"
                                        class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-800"
                                    >
                                        <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        Descarcă: {{ contract.document_path.split('/').pop() }}
                                    </a>
                                </div>
                                <input
                                    id="document"
                                    type="file"
                                    @input="form.document = $event.target.files[0]"
                                    accept=".pdf,.doc,.docx"
                                    class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                                />
                                <p class="mt-1 text-xs text-gray-400">Încarcă un fișier nou pentru a înlocui documentul existent</p>
                            </div>

                            <div>
                                <InputLabel for="notes" value="Note" />
                                <textarea
                                    id="notes"
                                    v-model="form.notes"
                                    rows="2"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3">
                    <Link :href="route('contracts.show', contract.id)">
                        <SecondaryButton type="button">Anulează</SecondaryButton>
                    </Link>
                    <PrimaryButton type="submit" :disabled="form.processing">
                        Salvează Modificările
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
