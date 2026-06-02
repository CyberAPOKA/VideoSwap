<script setup lang="ts">
const props = defineProps<{
  file?: File | null;
  url?: string | null;
  kind: "video" | "image";
}>();

const objectUrl = ref<string | null>(null);

watch(
  () => props.file,
  (next) => {
    if (objectUrl.value) URL.revokeObjectURL(objectUrl.value);
    objectUrl.value = next ? URL.createObjectURL(next) : null;
  },
  { immediate: true }
);

onBeforeUnmount(() => {
  if (objectUrl.value) URL.revokeObjectURL(objectUrl.value);
});

const src = computed(() => objectUrl.value || props.url || null);
</script>

<template>
  <div class="rounded-lg border border-white/10 bg-white/5 p-3">
    <div v-if="!src" class="text-sm text-white/60">Sem preview</div>
    <video
      v-else-if="kind === 'video'"
      class="w-full rounded-md"
      :src="src"
      controls
    />
    <img v-else class="w-full rounded-md object-contain" :src="src" alt="Preview" />
  </div>
</template>

