<script setup lang="ts">
definePageMeta({ layout: 'auth' })

const { login } = useAuth()
const api = useApi()
const { data: setup } = await useAsyncData('setup-status', () =>
  api<{ data: { configured: boolean } }>('/setup/status'),
)
const form = reactive({ email: '', password: '' })
const errorMessage = ref('')
const pending = ref(false)

const submit = async () => {
  pending.value = true
  errorMessage.value = ''

  try {
    await login(form.email, form.password)
    await navigateTo('/dashboard')
  }
  catch (error: any) {
    errorMessage.value = error?.data?.message || 'No fue posible iniciar sesión.'
  }
  finally {
    pending.value = false
  }
}
</script>

<template>
  <form class="rounded-2xl border border-white/10 bg-slate-900 p-8" @submit.prevent="submit">
    <h1 class="text-2xl font-semibold">Iniciar sesión</h1>
    <p class="mt-2 text-sm text-slate-400">Accede al panel cliente de Boty Connect.</p>

    <div class="mt-6 space-y-4">
      <label class="block text-sm">
        <span class="text-slate-300">Correo</span>
        <input v-model="form.email" type="email" required class="mt-2 w-full rounded-lg border border-white/10 bg-slate-950 px-4 py-3 outline-none focus:border-emerald-400">
      </label>
      <label class="block text-sm">
        <span class="text-slate-300">Contraseña</span>
        <input v-model="form.password" type="password" required class="mt-2 w-full rounded-lg border border-white/10 bg-slate-950 px-4 py-3 outline-none focus:border-emerald-400">
      </label>
    </div>

    <p v-if="errorMessage" class="mt-4 text-sm text-red-400">{{ errorMessage }}</p>

    <button :disabled="pending" class="mt-6 w-full rounded-lg bg-emerald-500 px-4 py-3 font-semibold text-slate-950 disabled:opacity-50">
      {{ pending ? 'Ingresando…' : 'Ingresar' }}
    </button>

    <p v-if="!setup?.data.configured" class="mt-5 text-center text-sm text-slate-400">
      ¿Primera instalación?
      <NuxtLink to="/register" class="text-emerald-400">Configurar empresa</NuxtLink>
    </p>
  </form>
</template>
