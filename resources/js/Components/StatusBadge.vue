<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
    },
});

const normalized = computed(() => props.status.toLowerCase());

const badgeStyle = computed(() => {
    const map = {
        active: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        hired: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        offered: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        shortlisted: 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
        interview: 'bg-blue-50 text-blue-700 ring-blue-600/20',
        submitted: 'bg-amber-50 text-amber-700 ring-amber-600/20',
        draft: 'bg-slate-100 text-slate-700 ring-slate-500/20',
        paused: 'bg-amber-50 text-amber-700 ring-amber-600/20',
        closed: 'bg-slate-100 text-slate-600 ring-slate-500/20',
        rejected: 'bg-rose-50 text-rose-700 ring-rose-600/20',
        withdrawn: 'bg-slate-100 text-slate-600 ring-slate-500/20',
        candidate: 'bg-sky-50 text-sky-700 ring-sky-600/20',
        employer: 'bg-violet-50 text-violet-700 ring-violet-600/20',
        admin: 'bg-rose-50 text-rose-700 ring-rose-600/20',
    };

    return map[normalized.value] || 'bg-slate-100 text-slate-700 ring-slate-500/20';
});

const label = computed(() =>
    normalized.value
        .replace(/_/g, ' ')
        .replace(/\b\w/g, (c) => c.toUpperCase()),
);
</script>

<template>
    <span
        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset"
        :class="badgeStyle"
        :aria-label="`Status: ${label}`"
    >
        {{ label }}
    </span>
</template>