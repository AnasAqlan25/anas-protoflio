<template>
  <div>
    <h1>{{ template ? 'Edit' : 'Create' }} Template</h1>

    <div class="template-builder">
      <div>
        <label>Name</label>
        <input v-model="form.name" />
      </div>
      <div>
        <label>Slug</label>
        <input v-model="form.slug" />
      </div>
      <div>
        <label>Description</label>
        <textarea v-model="form.description"></textarea>
      </div>

      <hr />

      <h2>Sections</h2>
      <div v-for="(s, si) in sections" :key="s.id" class="section">
        <input v-model="s.title" placeholder="Section title" />
        <label><input type="checkbox" v-model="s.repeatable" /> Repeatable</label>
        <button @click="removeSection(si)">Remove Section</button>

        <div class="fields">
          <h4>Fields</h4>
          <div v-for="(f, fi) in s.fields" :key="f.id" class="field">
            <input v-model="f.label" placeholder="Label" />
            <input v-model="f.name" placeholder="Name (unique)" />
            <select v-model="f.type">
              <option value="text">Text</option>
              <option value="textarea">Textarea</option>
              <option value="date">Date</option>
              <option value="number">Number</option>
              <option value="select">Select</option>
              <option value="file">File</option>
              <option value="checkbox">Checkbox</option>
            </select>
            <label><input type="checkbox" v-model="f.multiple" /> Multiple</label>
            <button @click="removeField(si, fi)">Remove Field</button>

            <div v-if="f.type === 'select'">
              <label>Options (comma separated)</label>
              <input v-model="f.optionsText" @change="syncOptions(f)" />
            </div>
          </div>
          <button @click="addField(si)">Add Field</button>
        </div>
      </div>

      <button @click="addSection">Add Section</button>

      <hr />

      <h3>Preview Structure (JSON)</h3>
      <pre>{{ JSON.stringify({ sections }, null, 2) }}</pre>

      <div style="margin-top:1rem">
        <button @click="save">Save Template</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Inertia } from '@inertiajs/inertia'
import { reactive } from 'vue'
const props = defineProps({ template: Object })

const uid = () => Date.now().toString(36) + Math.random().toString(36).slice(2,8)

const form = reactive({
  name: props.template?.name || '',
  slug: props.template?.slug || '',
  description: props.template?.description || '',
})

const sections = reactive(props.template?.structure?.sections ? props.template.structure.sections.map(s => ({
  id: s.id ?? uid(),
  title: s.title || '',
  repeatable: s.repeatable || false,
  fields: (s.fields || []).map(f => ({ id: f.id ?? uid(), label: f.label || '', name: f.name || '', type: f.type || 'text', multiple: f.multiple || false, options: f.options || [], optionsText: (f.options || []).join(',') }))
})) : [])

function addSection() {
  sections.push({ id: uid(), title: 'New Section', repeatable: false, fields: [] })
}
function removeSection(i) { sections.splice(i,1) }
function addField(si) { sections[si].fields.push({ id: uid(), label: 'New Field', name: 'field_' + uid(), type: 'text', multiple: false, options: [], optionsText: '' }) }
function removeField(si, fi) { sections[si].fields.splice(fi,1) }
function syncOptions(f) { f.options = f.optionsText.split(',').map(s=>s.trim()).filter(Boolean) }

function save() {
  const payload = {
    name: form.name,
    slug: form.slug,
    description: form.description,
    structure: JSON.stringify({ sections: sections.map(s => ({ id: s.id, title: s.title, repeatable: s.repeatable, fields: s.fields.map(f => ({ id: f.id, label: f.label, name: f.name, type: f.type, multiple: f.multiple, options: f.options })) })) })
  }
  if (props.template) {
    Inertia.put(`/admin/resume-templates/${props.template.id}`, payload)
  } else {
    Inertia.post('/admin/resume-templates', payload)
  }
}
</script>
