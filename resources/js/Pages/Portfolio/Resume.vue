<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({ resume: Object });

function getValue(field) {
  if (!field) return '';
  if (Array.isArray(field.value)) return field.value.join(', ');
  if (field.multiple && typeof field.value === 'string') {
    return field.value.split(/\r?\n/).map(s => s.trim()).filter(Boolean).join(', ');
  }
  return field.value || field.details || '';
}

function findField(fields, name) {
  if (!fields) return null;
  for (const f of fields) {
    if (f.name === name) return f;
  }
  return null;
}

function findFieldInSection(section, name) {
  if (!section) return null;
  // check direct fields
  if (section.fields && section.fields.length) {
    const f = findField(section.fields, name);
    if (f) return f;
  }
  // check items' fields
  if (section.items && section.items.length) {
    for (const it of section.items) {
      if (!it.fields) continue;
      const f = findField(it.fields, name);
      if (f) return f;
    }
  }
  return null;
}
</script>

<template>
  <Head title="السيرة الذاتية" />
  <main class="shell">
    <div class="resume-grid">
      <aside class="resume-side">
        <div class="side-inner">
          <div class="portrait">
            <img v-if="resume && resume.profile_image" :src="`/storage/${resume.profile_image}`" alt="profile" />
            <div v-else class="portrait-placeholder"></div>
          </div>
          <div class="side-name">
            <h2>{{ (resume && resume.title) || 'السيرة' }}</h2>
          </div>

          <div class="side-contact">
            <h4>CONTACT</h4>
            <ul>
              <li v-if="resume">
                <strong>الهاتف:</strong>
                <div>{{ (()=>{ const s = resume.content.find(s=>s.title==='البيانات الشخصية'); if(!s) return ''; const f = findFieldInSection(s,'phone'); return f? getValue(f): '' })() }}</div>
              </li>
              <li v-if="resume">
                <strong>البريد:</strong>
                <div>{{ (()=>{ const s = resume.content.find(s=>s.title==='البيانات الشخصية'); if(!s) return ''; const f = findFieldInSection(s,'email'); return f? getValue(f): '' })() }}</div>
              </li>
            </ul>
          </div>

          <div class="side-skills" v-if="resume">
            <h4>SKILLS</h4>
            <ul>
              <li v-for="(s, idx) in ( (()=>{ const sec = resume.content.find(s=>s.title==='الهوايات'); const f = findFieldInSection(sec,'hobbies'); return f? getValue(f).split(',') : [] })() )" :key="idx">{{ s.trim() }}</li>
            </ul>
          </div>
        </div>
      </aside>

      <section class="resume-main">
        <div class="paper">
          <h1 class="paper-title">{{ (resume && resume.title) || 'السيرة' }}</h1>

          <section v-for="(section, sidx) in (resume && resume.content) || []" :key="sidx" class="paper-section">
            <h3 class="section-title">{{ section.title }}</h3>

            <div v-if="section.title === 'الخبرات' && section.items && section.items.length" class="experience-list">
              <div v-for="(item, itidx) in section.items" :key="item.id" class="exp-item">
                <div class="exp-date">{{ getValue(findField(item.fields, 'duration') || findField(item.fields,'study_date') || {}) }}</div>
                <div class="exp-body">
                  <h4 class="exp-role">{{ getValue(findField(item.fields,'job') || findField(item.fields,'job1') || {}) }}</h4>
                  <div class="exp-company">{{ getValue(findField(item.fields,'company') || findField(item.fields,'institution') || {}) }}</div>
                  <p class="exp-desc">{{ getValue(findField(item.fields,'description') || findField(item.fields,'details') || {}) }}</p>
                </div>
              </div>
            </div>

            <div v-else>
              <div v-if="section.fields && section.fields.length">
                <div v-for="(f, fi) in section.fields" :key="fi" class="field-row">
                  <strong v-if="f.label">{{ f.label }}:</strong>
                  <span>{{ getValue(f) }}</span>
                </div>
              </div>
            </div>
          </section>
        </div>
      </section>
    </div>
  </main>
</template>
