<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import {
    Menu,
    MenuButton,
    MenuItem,
    MenuItems,
    Disclosure,
    DisclosureButton,
    DisclosurePanel,
} from '@headlessui/vue';
import {
    Bars3Icon,
    XMarkIcon,
    HomeIcon,
    UserGroupIcon,
    DocumentTextIcon,
    CurrencyDollarIcon,
    CogIcon,
    FolderIcon,
    UsersIcon,
    ClipboardDocumentListIcon,
    ChevronDownIcon,
} from '@heroicons/vue/24/outline';

const page = usePage();
const user = computed(() => page.props.auth.user);
const appName = computed(() => page.props.appName || 'ERP Asociație');

const navigation = [
    { name: 'Dashboard', href: route('dashboard'), icon: HomeIcon, current: route().current('dashboard') },
    { name: 'Sponsori', href: route('sponsors.index'), icon: UserGroupIcon, current: route().current('sponsors.*') },
    { name: 'Contracte', href: route('contracts.index'), icon: DocumentTextIcon, current: route().current('contracts.*') },
    { name: 'Contribuții', href: route('contributions.index'), icon: CurrencyDollarIcon, current: route().current('contributions.*') },
    { name: 'Servicii', href: route('services.index'), icon: CogIcon, current: route().current('services.*') || route().current('platforms.*') || route().current('subscriptions.*') },
    { name: 'Resurse', href: route('resources.index'), icon: FolderIcon, current: route().current('resources.*') },
    { name: 'HR', href: route('employees.index'), icon: UsersIcon, current: route().current('employees.*') || route().current('teams.*') || route().current('hr.*') },
    { name: 'Sarcini', href: route('tasks.index'), icon: ClipboardDocumentListIcon, current: route().current('tasks.*') },
];

const showMobileMenu = ref(false);

const isLoading = ref(false);

onMounted(() => {
    router.on('start', () => isLoading.value = true);
    router.on('finish', () => isLoading.value = false);
});
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <!-- Loading Progress Bar -->
        <div v-if="isLoading" class="fixed top-0 left-0 right-0 z-50 h-1 bg-indigo-200 overflow-hidden">
            <div class="h-full w-1/3 bg-gradient-to-r from-indigo-500 via-purple-500 to-indigo-500 loading-bar-animation"></div>
        </div>

        <!-- Navigation -->
        <Disclosure as="nav" class="bg-white shadow-sm" v-slot="{ open }">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 justify-between">
                    <div class="flex">
                        <div class="flex flex-shrink-0 items-center">
                            <Link :href="route('dashboard')" class="text-xl font-bold text-indigo-600">
                                {{ appName }}
                            </Link>
                        </div>
                        <div class="hidden sm:-my-px sm:ml-6 sm:flex sm:space-x-8">
                            <Link
                                v-for="item in navigation"
                                :key="item.name"
                                :href="item.href"
                                :class="[
                                    item.current
                                        ? 'border-indigo-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                                    'inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium',
                                ]"
                            >
                                <component :is="item.icon" class="mr-1.5 h-5 w-5" />
                                {{ item.name }}
                            </Link>
                        </div>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:items-center">
                        <!-- Profile dropdown -->
                        <Menu as="div" class="relative ml-3">
                            <div>
                                <MenuButton class="relative flex rounded-full bg-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                    <span class="absolute -inset-1.5" />
                                    <span class="sr-only">Open user menu</span>
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-indigo-600 flex items-center justify-center text-white font-medium">
                                            {{ user?.name?.charAt(0).toUpperCase() }}
                                        </div>
                                        <span class="ml-2 text-gray-700">{{ user?.name }}</span>
                                        <ChevronDownIcon class="ml-1 h-4 w-4 text-gray-400" />
                                    </div>
                                </MenuButton>
                            </div>
                            <transition
                                enter-active-class="transition ease-out duration-200"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95"
                            >
                                <MenuItems class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                    <MenuItem v-slot="{ active }">
                                        <Link
                                            :href="route('profile.edit')"
                                            :class="[active ? 'bg-gray-100' : '', 'block px-4 py-2 text-sm text-gray-700']"
                                        >
                                            Profilul Meu
                                        </Link>
                                    </MenuItem>
                                    <MenuItem v-if="user?.role === 'admin'" v-slot="{ active }">
                                        <Link
                                            :href="route('users.index')"
                                            :class="[active ? 'bg-gray-100' : '', 'block px-4 py-2 text-sm text-gray-700']"
                                        >
                                            Gestionare Utilizatori
                                        </Link>
                                    </MenuItem>
                                    <div class="border-t border-gray-100"></div>
                                    <MenuItem v-slot="{ active }">
                                        <Link
                                            :href="route('logout')"
                                            method="post"
                                            as="button"
                                            :class="[active ? 'bg-gray-100' : '', 'block w-full px-4 py-2 text-left text-sm text-gray-700']"
                                        >
                                            Deconectare
                                        </Link>
                                    </MenuItem>
                                </MenuItems>
                            </transition>
                        </Menu>
                    </div>
                    <div class="-mr-2 flex items-center sm:hidden">
                        <!-- Mobile menu button -->
                        <DisclosureButton class="relative inline-flex items-center justify-center rounded-md bg-white p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <span class="absolute -inset-0.5" />
                            <span class="sr-only">Open main menu</span>
                            <Bars3Icon v-if="!open" class="block h-6 w-6" aria-hidden="true" />
                            <XMarkIcon v-else class="block h-6 w-6" aria-hidden="true" />
                        </DisclosureButton>
                    </div>
                </div>
            </div>

            <DisclosurePanel class="sm:hidden">
                <div class="space-y-1 pb-3 pt-2">
                    <Link
                        v-for="item in navigation"
                        :key="item.name"
                        :href="item.href"
                        :class="[
                            item.current
                                ? 'border-indigo-500 bg-indigo-50 text-indigo-700'
                                : 'border-transparent text-gray-600 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-800',
                            'block border-l-4 py-2 pl-3 pr-4 text-base font-medium',
                        ]"
                    >
                        {{ item.name }}
                    </Link>
                </div>
                <div class="border-t border-gray-200 pb-3 pt-4">
                    <div class="flex items-center px-4">
                        <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-medium">
                            {{ user?.name?.charAt(0).toUpperCase() }}
                        </div>
                        <div class="ml-3">
                            <div class="text-base font-medium text-gray-800">{{ user?.name }}</div>
                            <div class="text-sm font-medium text-gray-500">{{ user?.email }}</div>
                        </div>
                    </div>
                    <div class="mt-3 space-y-1">
                        <Link
                            :href="route('profile.edit')"
                            class="block px-4 py-2 text-base font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-800"
                        >
                            Profilul Meu
                        </Link>
                        <Link
                            v-if="user?.role === 'admin'"
                            :href="route('users.index')"
                            class="block px-4 py-2 text-base font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-800"
                        >
                            Gestionare Utilizatori
                        </Link>
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="block w-full px-4 py-2 text-left text-base font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-800"
                        >
                            Deconectare
                        </Link>
                    </div>
                </div>
            </DisclosurePanel>
        </Disclosure>

        <!-- Page Heading -->
        <header class="bg-white shadow" v-if="$slots.header">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Flash Messages -->
        <div v-if="$page.props.flash?.success" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-md bg-green-50 p-4">
                <div class="flex">
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">{{ $page.props.flash.success }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="$page.props.flash?.error" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-md bg-red-50 p-4">
                <div class="flex">
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">{{ $page.props.flash.error }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <main>
            <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
                <slot />
            </div>
        </main>
    </div>
</template>
