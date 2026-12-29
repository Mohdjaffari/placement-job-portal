<script setup>
import { Link } from '@inertiajs/vue3';
import KpiCard from '@/Components/KpiCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import EmptyState from '@/Components/EmptyState.vue';

defineProps({
    stats: {
        type: Object,
        required: true,
    },
});

const formatDate = (iso) => {
    if (!iso) return '';
    return new Date(iso).toLocaleDateString(undefined, {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
};
</script>

<template>
    <div class="space-y-6">
        <!-- Profile Completeness & Quick Action -->
        <section
            aria-labelledby="completeness-heading"
            class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6"
        >
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 id="completeness-heading" class="text-base font-semibold text-slate-900">
                        Profile Completeness
                    </h2>
                    <p class="mt-0.5 text-sm text-slate-500">
                        {{ stats.completedFields }} of {{ stats.totalFields }} profile sections completed.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <Link
                        :href="route('profile.edit')"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Update Profile
                    </Link>
                    <Link
                        href="/opportunities"
                        class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                    >
                        Browse {{ stats.activeOpportunitiesCount }} Active Jobs
                    </Link>
                </div>
            </div>

            <div class="mt-4">
                <div class="mb-1.5 flex items-center justify-between text-xs font-medium text-slate-600">
                    <span>Progress</span>
                    <span>{{ stats.profileCompleteness }}%</span>
                </div>
                <div
                    class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100"
                    role="progressbar"
                    :aria-valuenow="stats.profileCompleteness"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-label="Profile completeness percentage"
                >
                    <div
                        class="h-full rounded-full bg-indigo-600 transition-all duration-300"
                        :style="{ width: `${stats.profileCompleteness}%` }"
                    />
                </div>
            </div>
        </section>

        <!-- KPI Grid -->
        <section aria-label="Application Metrics" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <KpiCard
                label="Total Applications"
                :value="stats.applicationsByStatus.total"
                subtitle="Across all statuses"
                accent="indigo"
            />
            <KpiCard
                label="Submitted"
                :value="stats.applicationsByStatus.submitted"
                subtitle="Awaiting employer review"
                accent="amber"
            />
            <KpiCard
                label="Shortlisted / Interview"
                :value="stats.applicationsByStatus.shortlisted + stats.applicationsByStatus.interview"
                subtitle="In active hiring stages"
                accent="indigo"
            />
            <KpiCard
                label="Hired"
                :value="stats.applicationsByStatus.hired"
                subtitle="Offers accepted"
                accent="emerald"
            />
        </section>

        <!-- Recent Application Status Timeline -->
        <section aria-labelledby="timeline-heading" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-4 flex items-center justify-between">
                <h2 id="timeline-heading" class="text-base font-semibold text-slate-900">
                    Recent Application Timeline
                </h2>
                <Link href="/opportunities" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">
                    Explore roles &rarr;
                </Link>
            </div>

            <EmptyState
                v-if="!stats.recentTimeline.length"
                title="No application activity yet"
                description="Once you apply to an opportunity, every status transition will appear here in chronological order."
            >
                <template #action>
                    <Link
                        href="/opportunities"
                        class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                    >
                        Find Opportunities
                    </Link>
                </template>
            </EmptyState>

            <ol v-else class="divide-y divide-slate-100">
                <li
                    v-for="item in stats.recentTimeline"
                    :key="item.id"
                    class="flex flex-col gap-2 py-3.5 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900">
                            {{ item.opportunity_title }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ item.company_name }}
                            <span v-if="item.note"> &middot; {{ item.note }}</span>
                        </p>
                    </div>
                    <div class="flex shrink-0 items-center gap-3">
                        <StatusBadge :status="item.to_status" />
                        <span class="text-xs text-slate-400">{{ formatDate(item.created_at) }}</span>
                    </div>
                </li>
            </ol>
        </section>
    </div>
</template>