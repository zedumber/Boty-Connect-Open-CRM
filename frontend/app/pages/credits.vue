<script setup lang="ts">
definePageMeta({ middleware: 'auth' })
const api = useApi()
const { data } = await useAsyncData('credits', async () => ({
  balance: await api<any>('/boty-connect/credits/balance'),
  ledger: await api<any>('/boty-connect/credits/ledger'),
}))
</script>

<template>
  <div>
    <PageHeader title="Créditos" description="Saldo, reservas y movimientos de la empresa." />
    <section class="grid gap-5 md:grid-cols-3">
      <FeatureCard title="Saldo" :description="String(data?.balance?.data?.balance ?? 0)" />
      <FeatureCard title="Reservado" :description="String(data?.balance?.data?.reserved_balance ?? 0)" />
      <FeatureCard title="Disponible" :description="String(data?.balance?.data?.available_balance ?? 0)" />
    </section>
    <div class="mt-8 overflow-hidden rounded-2xl border border-white/10">
      <table class="w-full text-left text-sm">
        <thead class="bg-white/5 text-slate-400"><tr><th class="p-4">Tipo</th><th class="p-4">Descripción</th><th class="p-4">Monto</th><th class="p-4">Fecha</th></tr></thead>
        <tbody><tr v-for="entry in data?.ledger?.data" :key="entry.id" class="border-t border-white/10"><td class="p-4">{{ entry.type }}</td><td class="p-4">{{ entry.description }}</td><td class="p-4">{{ entry.amount }}</td><td class="p-4">{{ entry.created_at }}</td></tr></tbody>
      </table>
    </div>
  </div>
</template>
