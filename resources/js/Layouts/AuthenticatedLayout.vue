<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import StatusBadge from '@/Components/StatusBadge.vue';

const page = usePage();
const sidebarOpen = ref(false);
const dismissedFlash = ref(null);

const user = computed(() => page.props.auth?.user ?? {});
const userRole = computed(() => user.value.role ?? 'candidate');

const flashSuccess = computed(() =>
    dismissedFlash.value === page.props.flash?.success ? null : page.props.flash?.success,
);
const flashError = computed(() =>
    dismissedFlash.value === page.props.flash?.error ? null : page.props.flash?.error,
);

const navItems = computed(() => {
    const common = [
        { label: 'Dashboard', href: route('dashboard'), active: route().current('dashboard') },
        { label: 'Profile', href: route('profile.edit'), active: route().current('profile.*') },
    ];

    if (userRole.value === 'employer') {
        return [
            common[0],
            { label: 'Opportunities', href: '/opportunities', active: false },
            common[1],
        ];
    }

    if (userRole.value === 'admin') {
        return [
            common[0],
            { label: 'Opportunities', href: '/opportunities', active: false },
            common[1],
        ];
    }

    return [
        common[0],
        { label: 'Browse Jobs', href: '/opportunities', active: false },
        common[1],
    ];
});
</script>

<template>
    <div class="min-h-screen overflow-x-hidden bg-slate-50 text-slate-900">
        <!-- Mobile Slide-Over Backdrop -->
        <div
            v-if="sidebarOpen"
            class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs lg:hidden"
            aria-hidden="true"
            @click="sidebarOpen = false"
        />

        <!-- Mobile Slide-Over Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-slate-900 text-white transition-transform duration-200 lg:hidden"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            aria-label="Mobile Navigation"
        >
            <div class="flex h-16 items-center justify-between border-b border-slate-800 px-5">
                <Link :href="route('dashboard')" class="text-base font-bold tracking-tight text-white">
                    Placement<span class="text-indigo-400">.pk</span>
                </Link>
                <button
                    type="button"
                    class="rounded-lg p-1.5 text-slate-300 hover:bg-slate-800 hover:text-white"
                    aria-label="Close navigation menu"
                    @click="sidebarOpen = false"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 px-3 py-4">
                <Link
                    v-for="item in navItems"
                    :key="item.label"
                    :href="item.href"
                    class="flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition"
                    :class="item.active ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white'"
                    @click="sidebarOpen = false"
                >
                    {{ item.label }}
                </Link>
            </nav>

            <div class="border-t border-slate-800 p-4">
                <div class="mb-3 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-white">{{ user.name }}</p>
                        <p class="truncate text-xs text-slate-400">{{ user.email }}</p>
                    </div>
                    <StatusBadge :status="userRole" />
                </div>
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="w-full rounded-lg bg-slate-800 px-3 py-2 text-center text-xs font-semibold text-slate-200 hover:bg-slate-700"
                >
                    Log Out
                </Link>
            </div>
        </aside>

        <!-- Desktop Fixed Sidebar -->
        <aside
            class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 lg:flex lg:w-64 lg:flex-col lg:bg-slate-900 lg:text-white"
            aria-label="Sidebar Navigation"
        >
            <div class="flex h-16 items-center border-b border-slate-800 px-6">
                <Link :href="route('dashboard')" class="text-lg font-bold tracking-tight text-white">
                    Placement<span class="text-indigo-400">.pk</span>
                </Link>
            </div>

            <nav class="flex-1 space-y-1 px-3 py-5">
                <Link
                    v-for="item in navItems"
                    :key="item.label"
                    :href="item.href"
                    class="flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition"
                    :class="item.active ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white'"
                >
                    {{ item.label }}
                </Link>
            </nav>

            <div class="border-t border-slate-800 p-4">
                <div class="mb-3 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-white">{{ user.name }}</p>
                        <p class="truncate text-xs text-slate-400">{{ user.email }}</p>
                    </div>
                    <StatusBadge :status="userRole" />
                </div>
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="w-full rounded-lg bg-slate-800 px-3 py-2 text-center text-xs font-semibold text-slate-200 transition hover:bg-slate-700"
                >
                    Log Out
                </Link>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex min-h-screen flex-col lg:pl-64">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white/95 px-4 backdrop-blur-xs sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
                        aria-label="Open navigation menu"
                        @click="sidebarOpen = true"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="min-w-0 truncate">
                        <slot name="header" />
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    <StatusBadge :status="userRole" />
                    <span class="hidden text-sm font-medium text-slate-700 sm:inline">
                        {{ user.name }}
                    </span>
                </div>
            </header>

            <!-- Flash Banners -->
            <div v-if="flashSuccess || flashError" class="px-4 pt-4 sm:px-6 lg:px-8">
                <div
                    v-if="flashSuccess"
                    role="alert"
                    class="flex items-center justify-between gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
                >
                    <span>{{ flashSuccess }}</span>
                    <button
                        type="button"
                        class="text-emerald-700 hover:text-emerald-900"
                        aria-label="Dismiss success message"
                        @click="dismissedFlash = flashSuccess"
                    >
                        &times;
                    </button>
                </div>
                <div
                    v-if="flashError"
                    role="alert"
                    class="flex items-center justify-between gap-3 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"
                >
                    <span>{{ flashError }}</span>
                    <button
                        type="button"
                        class="text-rose-700 hover:text-rose-900"
                        aria-label="Dismiss error message"
                        @click="dismissedFlash = flashError"
                    >
                        &times;
                    </button>
                </div>
            </div>

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto w-full max-w-7xl">
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>