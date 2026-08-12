<template>
  <div>
    <h1>Resume Templates</h1>
    <Link href="/admin/resume-templates/create">Create Template</Link>
    <ul>
      <li v-for="t in templates" :key="t.id">
        <Link :href="`/admin/resume-templates/${t.id}/edit`">{{ t.name }}</Link>
        <Link :href="`/admin/resume-templates/${t.id}/export`" class="ml-2">Export</Link>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/inertia-vue3'
const props = defineProps({ templates: Array })
</script>
