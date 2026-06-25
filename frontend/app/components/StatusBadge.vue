<script setup lang="ts">
defineProps<{ status: string }>()
</script>

<template>
  <span class="rounded-full bg-emerald-400/10 px-2.5 py-1 text-xs font-medium text-emerald-300">
    {{ status }}
  </span>
</template>
