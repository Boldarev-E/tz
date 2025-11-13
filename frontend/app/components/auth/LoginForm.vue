<script setup lang="ts">
import { loginSchema, type LoginFormData } from '~/schemas/auth.schema'

const authStore = useAuth()
const router = useRouter()

const generalError = ref<string | null>(null)

const initialValues: LoginFormData = {
  email: '',
  password: '',
}

const form = useForm({
  initialValues,
  schema: loginSchema,
  onSubmit: async (values) => {
    generalError.value = null
    
    const result = await authStore.login(values)
    
    if (result.success) {
      await router.push('/reviews/list')
    } else {
      generalError.value = result.error
      if (result.errors) {
        form.setErrors(result.errors)
      }
    }
  },
})
</script>

<template>
  <div class="w-full">
    <AppAlert
      v-if="generalError"
      variant="destructive"
      dismissible
      class="mb-6"
      @dismiss="generalError = null"
    >
      {{ generalError }}
    </AppAlert>

    <form @submit.prevent="form.handleSubmit" class="space-y-4">
      <AppInput
        :model-value="form.values.email.value"
        label="Email"
        type="email"
        placeholder="example@mail.com"
        required
        autocomplete="email"
        :error="form.errors.value.email"
        @update:model-value="form.setFieldValue('email', $event)"
      />

      <AppInput
        :model-value="form.values.password.value"
        label="Пароль"
        type="password"
        placeholder="Введите пароль"
        required
        autocomplete="current-password"
        :error="form.errors.value.password"
        @update:model-value="form.setFieldValue('password', $event)"
      />

      <AppButton
        type="submit"
        variant="primary"
        size="md"
        :loading="form.isSubmitting.value"
        :disabled="!form.isValid.value || form.isSubmitting.value"
        full-width
      >
        Войти
      </AppButton>
    </form>

    <p class="text-center text-sm text-muted-foreground mt-6">
      Нет аккаунта?
      <NuxtLink to="/auth/register" class="text-primary hover:underline font-medium">
        Зарегистрируйтесь
      </NuxtLink>
    </p>
  </div>
</template>

