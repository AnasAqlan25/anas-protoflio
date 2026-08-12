<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
  stats: Object,
  recentProjects: Array,
});

const navItems = [
  { label: 'الرئيسية', href: '/admin', active: true },
  { label: 'المشاريع', href: '/admin/projects' },
  { label: 'إضافة مشروع', href: '/admin/projects/create' },
  { label: 'اعدادات السيرة', href: '/admin/resume-templates' },
  { label: 'ادخال البيانات', href: '/admin/resume-entries' },
  { label: 'السيرة الذاتية (محرر قديم)', href: '/admin/resume' },
  { label: 'الموقع', href: '/' },
];
</script>

<template>
  <Head title="لوحة التحكم" />
  <main class="admin-dashboard-shell">
    <aside class="admin-sidebar">
      <div class="sidebar-brand">
        <span class="brand-mark">A</span>
        <div>
          <strong>أنس</strong>
          <small>Admin Panel</small>
        </div>
      </div>

      <nav class="sidebar-nav">
        <Link v-for="item in navItems" :key="item.label" :href="item.href" :class="['nav-item', { active: item.active }]">
          {{ item.label }}
        </Link>
      </nav>

      <div class="sidebar-card">
        <span>الحالة</span>
        <strong>متصل</strong>
        <small>النظام يعمل بشكل طبيعي</small>
      </div>
    </aside>

    <section class="admin-content">
      <header class="admin-topbar">
        <div>
          <span class="kicker">لوحة التحكم</span>
          <h1>لوحة الإدارة</h1>
        </div>
        <div class="row-actions">
          <Link class="admin-btn" href="/">عرض الموقع</Link>
          <Link class="btn btn-blue" href="/admin/projects/create">+ مشروع جديد</Link>
          <Link class="btn" href="/admin/resume-templates">اعدادات السيرة</Link>
          <Link class="btn" href="/admin/resume-entries">ادخال البيانات</Link>
        </div>
      </header>

      <div class="stats-grid">
        <article class="stat-card accent-blue">
          <span>إجمالي المشاريع</span>
          <strong>{{ stats.total }}</strong>
          <small>كل المشاريع المسجلة</small>
        </article>

        <article class="stat-card accent-green">
          <span>منشور</span>
          <strong>{{ stats.published }}</strong>
          <small>متاحة للجمهور</small>
        </article>

        <article class="stat-card accent-orange">
          <span>مسودات</span>
          <strong>{{ stats.drafts }}</strong>
          <small>تحت التطوير</small>
        </article>

        <article class="stat-card accent-purple">
          <span>مميز</span>
          <strong>{{ stats.featured }}</strong>
          <small>مشاريع بارزة</small>
        </article>
      </div>

      <div class="content-grid">
        <section class="panel large-panel">
          <div class="panel-head">
            <h2>آخر المشاريع</h2>
            <Link class="text-link" href="/admin/projects">عرض الكل</Link>
          </div>

          <div v-if="recentProjects && recentProjects.length" class="project-list">
            <div v-for="project in recentProjects" :key="project.id" class="project-row">
              <div>
                <b>{{ project.title }}</b>
                <small>{{ project.category }} • {{ project.status }}</small>
              </div>
              <div class="row-tags">
                <span v-if="project.featured" class="tag-badge feature">مميز</span>
                <span class="tag-badge date">{{ project.updated_at }}</span>
              </div>
            </div>
          </div>

          <div v-else class="empty-state">لا توجد مشاريع حتى الآن.</div>
        </section>

        <section class="panel side-panel">
          <div class="panel-head">
            <h2>إجراءات سريعة</h2>
          </div>

          <div class="quick-actions">
            <Link class="action-btn" href="/admin/projects">إدارة المشاريع</Link>
            <Link class="action-btn" href="/admin/projects/create">إضافة مشروع</Link>
            <Link class="action-btn" href="/">مراجعة الموقع</Link>
          </div>

          <div class="mini-activity">
            <h3>النشاط الأخير</h3>
            <ul>
              <li>تم تحديث المشروع الرئيسي.</li>
              <li>تمت إضافة مشروع جديد.</li>
              <li>تم تجهيز الصفحة الرئيسية.</li>
            </ul>
          </div>
        </section>
      </div>
    </section>
  </main>
</template>
