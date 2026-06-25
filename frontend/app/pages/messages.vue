<script setup lang="ts">
definePageMeta({ middleware: 'auth' })
const api = useApi()
const { data: accounts } = await useAsyncData('message-accounts', () => api<any>('/boty-connect/accounts'))
const form = reactive({ account_id: '', to: '', body: '' })
const responseMessage = ref('')

const send = async () => {
  const response = await api<any>('/boty-connect/messages', {
    method: 'POST',
    body: {
      account_id: form.account_id || accounts.value?.data?.[0]?.id,
      to: form.to,
      type: 'text',
      text: { body: form.body },
    },
  })
  responseMessage.value = `Mensaje ${response.data.status}: ${response.data.id}`
}
</script>

<template>
  <div>
    <PageHeader title="Mensaje individual" description="Disponible dentro de la ventana de atención de 24 horas." />
    <form class="max-w-2xl space-y-4 rounded-2xl border border-white/10 bg-slate-900 p-6" @submit.prevent="send">
      <select v-model="form.account_id" class="w-full rounded-lg bg-slate-950 px-4 py-3"><option value="">Número principal</option><option v-for="account in accounts?.data" :key="account.id" :value="account.id">{{ account.label }}</option></select>
      <input v-model="form.to" required class="w-full rounded-lg bg-slate-950 px-4 py-3" placeholder="573001112233">
      <textarea v-model="form.body" required rows="5" class="w-full rounded-lg bg-slate-950 px-4 py-3" placeholder="Mensaje" />
      <button class="rounded-lg bg-emerald-500 px-5 py-3 font-semibold text-slate-950">Enviar mensaje</button>
      <p v-if="responseMessage" class="text-sm text-emerald-400">{{ responseMessage }}</p>
    </form>
  </div>
</template>
