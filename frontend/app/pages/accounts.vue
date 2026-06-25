<script setup lang="ts">
definePageMeta({ middleware: 'auth' })
const api = useApi()
const { data, refresh } = await useAsyncData('accounts', () => api<any>('/boty-connect/accounts'))
const pending = ref(false)

const connect = async () => {
  pending.value = true
  try {
    const response = await api<any>('/boty-connect/accounts/coexistence-link', {
      method: 'POST',
      body: {
        label: 'Número principal',
        external_reference: 'open-crm',
        redirect_url: `${window.location.origin}/accounts`,
      },
    })
    window.open(response.data.onboarding_url, '_blank', 'noopener,noreferrer')
  }
  finally {
    pending.value = false
  }
}
</script>

<template>
  <div>
    <PageHeader title="Números conectados" description="Administra números de WhatsApp en modo coexistencial." />
    <div class="mb-6 flex justify-end">
      <button class="rounded-lg bg-emerald-500 px-4 py-2 font-semibold text-slate-950" @click="connect">
        {{ pending ? 'Generando…' : 'Conectar número' }}
      </button>
    </div>
    <div class="overflow-hidden rounded-2xl border border-white/10">
      <table class="w-full text-left text-sm">
        <thead class="bg-white/5 text-slate-400"><tr><th class="p-4">Nombre</th><th class="p-4">Número</th><th class="p-4">Modo</th><th class="p-4">Estado</th></tr></thead>
        <tbody>
          <tr v-for="account in data?.data" :key="account.id" class="border-t border-white/10">
            <td class="p-4">{{ account.label || account.name }}</td>
            <td class="p-4 text-slate-300">{{ account.phone_number }}</td>
            <td class="p-4">{{ account.connection_mode }}</td>
            <td class="p-4"><StatusBadge :status="account.status" /></td>
          </tr>
        </tbody>
      </table>
    </div>
    <button class="mt-4 text-sm text-slate-400 underline" @click="refresh()">Actualizar</button>
  </div>
</template>
