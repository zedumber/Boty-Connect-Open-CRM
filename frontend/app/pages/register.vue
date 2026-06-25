<script setup lang="ts">
definePageMeta({ layout: 'auth' })

const { register } = useAuth()
const api = useApi()
const setup = await api<{ data: { configured: boolean } }>('/setup/status')

if (setup.data.configured) {
  await navigateTo('/login')
}
const form = reactive({
  name: '',
  email: '',
  password: '',
  passwordConfirmation: '',
})
const errorMessage = ref('')
const pending = ref(false)

const submit = async () => {
  pending.value = true
  errorMessage.value = ''

  try {
    await register(form.name, form.email, form.password, form.passwordConfirmation)
    await navigateTo('/settings')
  }
  catch (error: any) {
    errorMessage.value = error?.data?.message || 'No fue posible crear la cuenta.'
  }
  finally {
    pending.value = false
  }
}
</script>

<template>
  <form class="rounded-2xl border border-white/10 bg-slate-900 p-8" @submit.prevent="submit">
    <p class="text-sm font-medium text-emerald-400">Paso 1 de 2</p>
    <h1 class="mt-2 text-2xl font-semibold">Configurar administrador</h1>
    <p class="mt-2 text-sm text-slate-400">
      Esta cuenta administrará la instalación de tu empresa.
    </p>

    <div class="mt-6 space-y-4">
      <input v-model="form.name" required placeholder="Nombre" class="w-full rounded-lg border border-white/10 bg-slate-950 px-4 py-3">
      <input v-model="form.email" type="email" required placeholder="Correo" class="w-full rounded-lg border border-white/10 bg-slate-950 px-4 py-3">
      <input v-model="form.password" type="password" required placeholder="Contraseña" class="w-full rounded-lg border border-white/10 bg-slate-950 px-4 py-3">
      <input v-model="form.passwordConfirmation" type="password" required placeholder="Confirmar contraseña" class="w-full rounded-lg border border-white/10 bg-slate-950 px-4 py-3">
    </div>

    <p v-if="errorMessage" class="mt-4 text-sm text-red-400">{{ errorMessage }}</p>
    <button :disabled="pending" class="mt-6 w-full rounded-lg bg-emerald-500 px-4 py-3 font-semibold text-slate-950">
      {{ pending ? 'Creando…' : 'Crear cuenta' }}
    </button>
  </form>
</template>
