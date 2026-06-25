<script setup lang="ts">
defineProps<{
  title: string
  description: string
}>()
</script>

<template>
  <article class="rounded-2xl border border-white/10 bg-white/5 p-6">
    <h2 class="text-lg font-semibold text-white">{{ title }}</h2>
    <p class="mt-3 text-sm leading-6 text-slate-400">{{ description }}</p>
  </article>
</template>
