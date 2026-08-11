<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
const props = defineProps({ project: Object });
const editing = !!props.project;
const form = useForm({
  title: props.project?.title ?? '',
  category: props.project?.category ?? 'تطوير مواقع',
  summary: props.project?.summary ?? '',
  description: props.project?.description ?? '',
  project_url: props.project?.project_url ?? '',
  github_url: props.project?.github_url ?? '',
  technologies: props.project?.technologies?.join(', ') ?? '',
  sort_order: props.project?.sort_order ?? 0,
  is_featured: props.project?.is_featured ?? false,
  is_published: props.project?.is_published ?? true,
  image: null,
  _method: editing ? 'put' : 'post',
});
const submit = () => form.post(editing ? `/admin/projects/${props.project.id}` : '/admin/projects', { forceFormData: true });
</script>

<template>
  <Head :title="editing ? 'تعديل مشروع' : 'إضافة مشروع'" />
  <main class="admin-page"><div class="shell">
    <div class="admin-head"><div><span class="kicker">لوحة التحكم</span><h1>{{ editing ? 'تعديل المشروع' : 'إضافة مشروع جديد' }}</h1></div><Link class="admin-btn" href="/admin/projects">العودة</Link></div>
    <form class="card" @submit.prevent="submit">
      <div class="form-grid"><label class="field">اسم المشروع<input v-model="form.title" required /></label><label class="field">التصنيف<select v-model="form.category"><option>تطوير مواقع</option><option>تحليل أنظمة</option><option>لوحات تحكم</option></select></label></div>
      <label class="field">الملخص<textarea v-model="form.summary" required maxlength="300" /></label>
      <label class="field">الوصف الكامل<textarea v-model="form.description" style="min-height:130px" /></label>
      <div class="form-grid"><label class="field">رابط المشروع<input v-model="form.project_url" type="url" /></label><label class="field">رابط GitHub<input v-model="form.github_url" type="url" /></label></div>
      <div class="form-grid"><label class="field">التقنيات مفصولة بفاصلة<input v-model="form.technologies" placeholder="Laravel, Vue.js, MySQL" /></label><label class="field">صورة المشروع<input type="file" accept="image/*" @change="form.image=$event.target.files[0]" /></label></div>
      <div class="checks"><label><input v-model="form.is_published" type="checkbox" /> منشور</label><label><input v-model="form.is_featured" type="checkbox" /> مشروع مميز</label></div>
      <p v-if="Object.keys(form.errors).length" class="errors">راجع الحقول المطلوبة والروابط المدخلة.</p>
      <button class="btn btn-blue" :disabled="form.processing">{{ editing ? 'حفظ التعديلات' : 'إضافة المشروع' }}</button>
    </form>
  </div></main>
</template>
