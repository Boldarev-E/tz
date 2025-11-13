<script setup lang="ts">
import { registerSchema, getPasswordRequirements, type RegisterFormData } from '~/schemas/auth.schema'

const authStore = useAuth()
const router = useRouter()

const generalError = ref<string | null>(null)

const initialValues: RegisterFormData = {
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
}

const form = useForm({
  initialValues,
  schema: registerSchema,
  onSubmit: async (values) => {
    generalError.value = null
    
    const result = await authStore.register(values)
    
    if (result.success) {
      await router.push('/dashboard')
    } else {
      generalError.value = result.error
      if (result.errors) {
        form.setErrors(result.errors)
      }
    }
  },
})

const passwordRequirements = computed(() => 
  getPasswordRequirements(form.values.password.value)
)

const showPasswordRequirements = computed(() => 
  form.values.password.value.length > 0
)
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
        :model-value="form.values.name.value"
        label="Имя"
        type="text"
        placeholder="Ваше имя"
        required
        autocomplete="name"
        :error="form.errors.value.name"
        @update:model-value="form.setFieldValue('name', $event)"
      />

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

      <div>
        <AppInput
          :model-value="form.values.password.value"
          label="Пароль"
          type="password"
          placeholder="Минимум 8 символов"
          required
          autocomplete="new-password"
          :error="form.errors.value.password"
          @update:model-value="form.setFieldValue('password', $event)"
        />
        
        <PasswordRequirements
          v-if="showPasswordRequirements"
          :requirements="passwordRequirements"
        />
      </div>

      <AppInput
        :model-value="form.values.password_confirmation.value"
        label="Подтверждение пароля"
        type="password"
        placeholder="Повторите пароль"
        required
        autocomplete="new-password"
        :error="form.errors.value.password_confirmation"
        @update:model-value="form.setFieldValue('password_confirmation', $event)"
      />

      <AppButton
        type="submit"
        variant="primary"
        size="md"
        :loading="form.isSubmitting.value"
        :disabled="!form.isValid.value || form.isSubmitting.value"
        full-width
      >
        Зарегистрироваться
      </AppButton>
    </form>

    <p class="text-center text-sm text-muted-foreground mt-6">
      Уже есть аккаунт?
      <NuxtLink to="/auth/login" class="text-primary hover:underline font-medium">
        Войдите
      </NuxtLink>
    </p>
  </div>
</template>

