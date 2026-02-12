<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { PencilIcon, TrashIcon, PlusIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    sponsor: Object,
});

const showContactModal = ref(false);
const editingContact = ref(null);

const contactForm = useForm({
    name: '',
    position: '',
    email: '',
    phone: '',
    is_primary: false,
    notes: '',
});

const openAddContact = () => {
    editingContact.value = null;
    contactForm.reset();
    showContactModal.value = true;
};

const openEditContact = (contact) => {
    editingContact.value = contact;
    contactForm.name = contact.name;
    contactForm.position = contact.position || '';
    contactForm.email = contact.email || '';
    contactForm.phone = contact.phone || '';
    contactForm.is_primary = contact.is_primary;
    contactForm.notes = contact.notes || '';
    showContactModal.value = true;
};

const saveContact = () => {
    if (editingContact.value) {
        contactForm.put(route('sponsors.contacts.update', [props.sponsor.id, editingContact.value.id]), {
            onSuccess: () => {
                showContactModal.value = false;
                contactForm.reset();
            },
        });
    } else {
        contactForm.post(route('sponsors.contacts.store', props.sponsor.id), {
            onSuccess: () => {
                showContactModal.value = false;
                contactForm.reset();
            },
        });
    }
};

const deleteContact = (contact) => {
    if (confirm(`Ești sigur că vrei să ștergi contactul "${contact.name}"?`)) {
        router.delete(route('sponsors.contacts.destroy', [props.sponsor.id, contact.id]));
    }
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('ro-RO');
};

const formatCurrency = (amount, currency = 'RON') => {
    return new Intl.NumberFormat('ro-RO', {
        style: 'currency',
        currency: currency,
    }).format(amount || 0);
};

const deleteSponsor = () => {
    if (confirm('Ești sigur că vrei să ștergi acest sponsor?')) {
        router.delete(route('sponsors.destroy', props.sponsor.id));
    }
};

const statusLabels = {
    active: 'Activ',
    inactive: 'Inactiv',
    pending: 'În așteptare',
};

const statusColors = {
    active: 'bg-green-100 text-green-800',
    inactive: 'bg-gray-100 text-gray-800',
    pending: 'bg-yellow-100 text-yellow-800',
};
</script>

<template>
    <Head :title="sponsor.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ sponsor.name }}</h2>
                    <p v-if="sponsor.company_name" class="text-gray-500">{{ sponsor.company_name }}</p>
                </div>
                <div class="flex gap-2">
                    <Link :href="route('sponsors.edit', sponsor.id)">
                        <SecondaryButton>
                            <PencilIcon class="h-4 w-4 mr-2" />
                            Editează
                        </SecondaryButton>
                    </Link>
                    <DangerButton @click="deleteSponsor">
                        <TrashIcon class="h-4 w-4 mr-2" />
                        Șterge
                    </DangerButton>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <!-- Info Card -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Informații Sponsor</h3>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tip Susținător</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ sponsor.supporter_type?.name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span :class="[statusColors[sponsor.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[sponsor.status] }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ sponsor.email || '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Telefon</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ sponsor.phone || '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Website</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <a v-if="sponsor.website" :href="sponsor.website" target="_blank" class="text-indigo-600 hover:underline">
                                    {{ sponsor.website }}
                                </a>
                                <span v-else>-</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Cod Fiscal</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ sponsor.fiscal_code || '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Început Parteneriat</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ formatDate(sponsor.partnership_start) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Sfârșit Parteneriat</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ formatDate(sponsor.partnership_end) }}</dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Adresă</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ sponsor.address || '-' }}</dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Note</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ sponsor.notes || '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Contacts -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Persoane de Contact</h3>
                    <PrimaryButton @click="openAddContact">
                        <PlusIcon class="h-4 w-4 mr-2" />
                        Adaugă Contact
                    </PrimaryButton>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <div v-if="sponsor.contacts?.length" class="space-y-4">
                        <div v-for="contact in sponsor.contacts" :key="contact.id" class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium">
                                    {{ contact.name }}
                                    <span v-if="contact.is_primary" class="ml-2 px-2 py-0.5 text-xs bg-indigo-100 text-indigo-800 rounded-full">Principal</span>
                                </p>
                                <p v-if="contact.position" class="text-sm text-gray-500">{{ contact.position }}</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="text-right text-sm">
                                    <p>{{ contact.email || '-' }}</p>
                                    <p class="text-gray-500">{{ contact.phone || '-' }}</p>
                                </div>
                                <div class="flex gap-2">
                                    <button @click="openEditContact(contact)" class="text-indigo-600 hover:text-indigo-900">
                                        <PencilIcon class="h-4 w-4" />
                                    </button>
                                    <button @click="deleteContact(contact)" class="text-red-600 hover:text-red-900">
                                        <TrashIcon class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p v-else class="text-gray-500 text-center py-4">Nu există persoane de contact.</p>
                </div>
            </div>

            <!-- Contracts -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Contracte</h3>
                    <Link :href="route('contracts.create') + '?sponsor=' + sponsor.id">
                        <PrimaryButton>Contract Nou</PrimaryButton>
                    </Link>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <div v-if="sponsor.contracts?.length" class="space-y-4">
                        <div v-for="contract in sponsor.contracts" :key="contract.id" class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium">{{ contract.contract_number }}</p>
                                <p class="text-sm text-gray-500">{{ contract.title }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-indigo-600">{{ formatCurrency(contract.total_value, contract.currency) }}</p>
                                <Link :href="route('contracts.show', contract.id)" class="text-sm text-indigo-600 hover:underline">
                                    Vezi detalii
                                </Link>
                            </div>
                        </div>
                    </div>
                    <p v-else class="text-gray-500 text-center py-4">Nu există contracte înregistrate.</p>
                </div>
            </div>

            <!-- Contributions -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Contribuții</h3>
                    <Link :href="route('contributions.create') + '?sponsor=' + sponsor.id">
                        <PrimaryButton>Adaugă Contribuție</PrimaryButton>
                    </Link>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <div v-if="sponsor.contributions?.length" class="space-y-4">
                        <div v-for="contribution in sponsor.contributions" :key="contribution.id" class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <div class="flex-1 min-w-0 mr-4">
                                <p class="font-medium">{{ contribution.contribution_type?.name }}</p>
                                <p class="text-sm text-gray-500">{{ formatDate(contribution.contribution_date) }}</p>
                                <p v-if="contribution.description" class="text-sm text-gray-700 mt-1 truncate" :title="contribution.description">
                                    {{ contribution.description }}
                                </p>
                                <p v-if="contribution.contract" class="text-xs text-indigo-600 mt-1">
                                    Contract: {{ contribution.contract.contract_number }}
                                </p>
                                <p v-else-if="contribution.contribution_type?.slug === 'sponsorizare'" class="text-xs text-orange-600 mt-1">
                                    ⚠ Fără contract asociat
                                </p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p v-if="contribution.amount" class="font-semibold text-green-600">{{ formatCurrency(contribution.amount, contribution.currency) }}</p>
                                <p v-else class="text-sm text-gray-500 italic">În natură</p>
                                <Link :href="route('contributions.show', contribution.id)" class="text-sm text-indigo-600 hover:underline">
                                    Vezi detalii
                                </Link>
                            </div>
                        </div>
                    </div>
                    <p v-else class="text-gray-500 text-center py-4">Nu există contribuții înregistrate.</p>
                </div>
            </div>
        </div>

        <!-- Contact Modal -->
        <Modal :show="showContactModal" @close="showContactModal = false">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">
                    {{ editingContact ? 'Editare Contact' : 'Adaugă Contact' }}
                </h2>

                <form @submit.prevent="saveContact" class="space-y-4">
                    <div>
                        <InputLabel for="contact_name" value="Nume *" />
                        <TextInput
                            id="contact_name"
                            v-model="contactForm.name"
                            type="text"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError :message="contactForm.errors.name" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="contact_position" value="Funcție" />
                        <TextInput
                            id="contact_position"
                            v-model="contactForm.position"
                            type="text"
                            class="mt-1 block w-full"
                            placeholder="ex: Director Marketing"
                        />
                        <InputError :message="contactForm.errors.position" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="contact_email" value="Email" />
                            <TextInput
                                id="contact_email"
                                v-model="contactForm.email"
                                type="email"
                                class="mt-1 block w-full"
                            />
                            <InputError :message="contactForm.errors.email" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="contact_phone" value="Telefon" />
                            <TextInput
                                id="contact_phone"
                                v-model="contactForm.phone"
                                type="text"
                                class="mt-1 block w-full"
                            />
                            <InputError :message="contactForm.errors.phone" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input
                            id="is_primary"
                            type="checkbox"
                            v-model="contactForm.is_primary"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        />
                        <label for="is_primary" class="ml-2 text-sm text-gray-600">
                            Contact principal
                        </label>
                    </div>

                    <div>
                        <InputLabel for="contact_notes" value="Note" />
                        <textarea
                            id="contact_notes"
                            v-model="contactForm.notes"
                            rows="2"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        ></textarea>
                        <InputError :message="contactForm.errors.notes" class="mt-2" />
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <SecondaryButton type="button" @click="showContactModal = false">
                            Anulează
                        </SecondaryButton>
                        <PrimaryButton type="submit" :disabled="contactForm.processing">
                            {{ editingContact ? 'Salvează' : 'Adaugă' }}
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
