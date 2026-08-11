<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
defineProps({ projects: Array });
const remove = (project) => {
  if (confirm(`حذف مشروع "${project.title}"؟`)) router.delete(`/admin/projects/${project.id}`);
};
</script>

<template>
  <Head title="إدارة المشاريع" />
  <main class="admin-page"><div class="shell">
    <div class="admin-head"><div><span class="kicker">لوحة التحكم</span><h1>إدارة المشاريع</h1></div><div class="row-actions"><Link class="admin-btn" href="/">عرض الموقع</Link><Link class="btn btn-blue" href="/admin/projects/create">+ مشروع جديد</Link></div></div>
    <div v-if="$page.props.flash?.success" class="card" style="color:#168358;margin-bottom:15px">{{ $page.props.flash.success }}</div>
    <div v-for="project in projects" :key="project.id" class="table-row"><div><b>{{ project.title }}</b><small>{{ project.category }} • {{ project.is_published ? 'منشور' : 'مسودة' }}</small></div><div class="row-actions"><Link class="admin-btn" :href="`/admin/projects/${project.id}/edit`">تعديل</Link><button class="danger" @click="remove(project)">حذف</button></div></div>
  </div></main>
</template>
