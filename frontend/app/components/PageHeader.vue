<script setup lang="ts">
defineProps<{
  title: string
  description?: string
}>()
</script>

<template>
  <header class="mb-8">
    <h1 class="text-3xl font-bold tracking-tight text-white">{{ title }}</h1>
    <p v-if="description" class="mt-2 text-slate-400">{{ description }}</p>
  </header>
</template>
