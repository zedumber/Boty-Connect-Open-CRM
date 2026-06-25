<script setup lang="ts">
const { token } = useAuth()
await navigateTo(token.value ? '/dashboard' : '/login')
</script>

<template>
  <div />
</template>
