import type { ParserSetting } from '~/types/reviews'

export const useParserSettings = () => {
  const client = useSanctumClient()
  
  const settings = ref<ParserSetting | null>(null)
  const loading = ref(false)
  const saving = ref(false)

  const fetchSettings = async () => {
    loading.value = true
    try {
      const data = await client<ParserSetting>('/api/parser-settings')
      settings.value = data
    } catch (error) {
      console.error('Failed to fetch settings', error)
    } finally {
      loading.value = false
    }
  }

  const saveSettings = async (yandexUrl: string) => {
    saving.value = true
    try {
      const data = await client<{ message: string; data: ParserSetting }>('/api/parser-settings', {
        method: 'PUT',
        body: { yandex_url: yandexUrl }
      })
      settings.value = data.data
      
      return data
    } catch (error) {
      console.error('Failed to save settings', error)
      throw error
    } finally {
      saving.value = false
    }
  }

  return {
    settings: readonly(settings),
    loading: readonly(loading),
    saving: readonly(saving),
    fetchSettings,
    saveSettings,
  }
}

