<script setup lang="ts">
definePageMeta({
  middleware: 'auth',
  layout: 'default',
})

const { settings, loading, saving, fetchSettings, saveSettings } = useParserSettings()
const yandexUrl = ref('')
const showSuccessMessage = ref(false)
const errorMessage = ref('')

onMounted(async () => {
  await fetchSettings()
  if (settings.value) {
    yandexUrl.value = settings.value.yandex_url
  }
})

const handleSubmit = async () => {
  errorMessage.value = ''
  showSuccessMessage.value = false
  
  try {
    await saveSettings(yandexUrl.value)
    showSuccessMessage.value = true
    
    // Скрыть сообщение через 5 секунд
    setTimeout(() => {
      showSuccessMessage.value = false
    }, 5000)
  } catch (error) {
    errorMessage.value = 'Ошибка при сохранении настроек. Проверьте URL.'
  }
}
</script>

<template>
  <div class="w-full mx-auto px-4 py-8 ">

    <h1 class="page-title">Подключить Яндекс</h1>

    <!-- Сообщение об успехе -->
    <div
      v-if="showSuccessMessage"
      class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800"
    >
      <div class="flex items-center">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
        <span class="font-medium">Настройки сохранены! Парсинг запущен.</span>
      </div>
    </div>

    <!-- Сообщение об ошибке -->
    <div
      v-if="errorMessage"
      class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800"
    >
      <div class="flex items-center">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
        </svg>
        <span>{{ errorMessage }}</span>
      </div>
    </div>

    <div v-if="loading" class="text-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
      <p class="mt-4 text-gray-600">Загрузка...</p>
    </div>

    <form v-else @submit.prevent="handleSubmit" class="">
      <div class="mb-6">
        <label for="yandex_url" class="block text-sm font-medium text-gray-700 mb-2 label">
          Укажите ссылку на Яндекс, пример <a href="https://yandex.ru/maps/org/samoye_populyarnoye_kafe/1010501395/reviews/" target="_blank">https://yandex.ru/maps/org/samoye_populyarnoye_kafe/1010501395/reviews/</a>
        </label>
        <input
          id="yandex_url"
          v-model="yandexUrl"
          type="url"
          required
          placeholder="https://yandex.ru/maps/org/..."
          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
          :disabled="saving"
        />
      </div>

      <div v-if="settings?.last_parsed_at" class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
        <div class="flex items-start">
          <svg class="w-5 h-5 text-blue-600 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
          </svg>
          <div>
            <p class="text-sm font-medium text-blue-800">Последний парсинг</p>
            <p class="text-sm text-blue-600">
              {{ new Date(settings.last_parsed_at).toLocaleString('ru-RU', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
              }) }}
            </p>
          </div>
        </div>
      </div>

      <div class="flex items-center justify-between">
        <button
          type="submit"
          :disabled="saving || !yandexUrl"
          class="btn-submit"
        >
          <span v-if="saving" class="flex items-center">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Сохранение и запуск парсинга...
          </span>
          <span v-else>Сохранить</span>
        </button>

      </div>
    </form>

  </div>
</template>

<style scoped>
.btn-submit {
  border-radius: 6px;
  background: rgba(51, 154, 240, 1);
  font-size: 14px;
  font-weight: 600;
  line-height: 17px;
  letter-spacing: 0px;
  color: #fff;
  padding: 5px 25px;
}

.page-title {
  font-size: 16px;
  font-weight: 600;
  line-height: 20px;
  letter-spacing: 0.2px;
  text-align: left;
  margin-bottom: 15px;
}

.label {
  font-size: 12px;
  font-weight: 600;
  line-height: 20px;
  letter-spacing: 0.2px;
  text-align: left;
  color: rgba(108, 117, 125, 1);
}

.label a {
  color: rgba(120, 131, 151, 1);
  font-size: 12px;
  font-weight: 400;
  line-height: 15px;
  letter-spacing: 0px;
  text-align: left;
  text-decoration-line: underline;
}
</style>

