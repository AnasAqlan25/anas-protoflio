<template>
  <div>
    <h1>Resume Entries</h1>
    <Link href="/admin/resume-entries/create">Create Entry</Link>
    <ul>
      <li v-for="e in entries" :key="e.id">
        <Link :href="`/admin/resume-entries/${e.id}/edit`">{{ e.title || 'Entry #' + e.id }}</Link>
        <span style="margin-left:8px">
          <button class="btn" @click.prevent="togglePublish(e.id)">{{ e.published ? 'Unpublish' : 'Publish' }}</button>
          <Link :href="`/admin/resume-entries/${e.id}/edit`">Edit</Link>
          <Link :href="`/admin/resume-entries/${e.id}/export`" class="ml-2">Export</Link>
        </span>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/inertia-vue3'
import { Inertia } from '@inertiajs/inertia'
const props = defineProps({ entries: Array })

function togglePublish(id) {
  Inertia.post(`/admin/resume-entries/${id}/publish`)
}
</script>
