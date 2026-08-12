<script setup>
import { Head, Link } from '@inertiajs/vue3';
import profileImage from '../../../images/profile.jpeg';

defineProps({ projects: Array, profile: Object });
const skills = [
  ['01','تطوير المواقع','بناء تطبيقات ويب عملية وسريعة ومتجاوبة مع مختلف الأجهزة.'],
  ['02','تحليل الأنظمة','تحويل الاحتياجات المعقدة إلى متطلبات وتدفقات وحلول واضحة.'],
  ['03','قواعد البيانات','تصميم بنية بيانات منظمة تدعم الأداء والتوسع المستقبلي.'],
];
const services = [
  { number: '01', title: 'تصميم واجهات ذكية', text: 'واجهة جذابة، سريعة، وسهلة الاستخدام توسع تفاعل المستخدم مع المنتج.' },
  { number: '02', title: 'تطوير أنظمة', text: 'حلول مبنية على احتياجاتك مع مرونة في التوسع والتحسين المستمر.' },
  { number: '03', title: 'تحسين الأداء', text: 'تنزيل وقت التحميل، تحسين تجربة الاستخدام، وتكامل سريع بين النظام والبيانات.' },
];
const processSteps = [
  { number: '01', title: 'فهم السياق', text: 'أفهم المشكلة، الهدف، والمتطلبات قبل كتابة أي سطر كود.' },
  { number: '02', title: 'بناء الحل', text: 'أصمم بنية واضحة وأبني الحل بشكل قابل للتوسع والسهولة في الإدارة.' },
  { number: '03', title: 'تحسين مستمر', text: 'أراقب، أختبر، وأطوّر الأداء لضمان تجربة ممتازة للمستخدم.' },
];
const metrics = [
  { value: '3', label: 'مجالات خبرة رئيسية' },
  { value: '100%', label: 'اهتمام بالتفاصيل' },
  { value: '24/7', label: 'تجاوب مع أفكارك' },
];
</script>

<template>
  <Head title="الرئيسية" />
  <nav class="nav shell" aria-label="Main navigation">
    <div class="brand">أنس<i /></div>
    <div class="navlinks"><a href="#about">عني</a><a href="#skills">خبراتي</a><a href="#work">أعمالي</a><a href="#contact">تواصل</a></div>
    <Link class="admin-btn" href="/login">لوحة التحكم</Link>
  </nav>
  <main>
    <section class="hero shell">
      <div class="hero-copy">
        <span class="tag">متاح لمشاريع جديدة</span>
        <div class="role">{{ profile.title }}</div>
        <h1>أبني حلولًا رقمية<span>تعمل بذكاء.</span></h1>
        <p>أنا {{ profile.name }}، حاصل على {{ profile.degree }}. {{ profile.bio }}</p>
        <div class="actions">
          <a class="btn btn-primary" href="#work">استكشف أعمالي ←</a>
          <a class="admin-btn" href="#contact">تحدث معي</a>
          <Link class="btn btn-outline" href="/resume">السيرة الذاتية</Link>
        </div>
      </div>
      <div class="visual">
        <div class="orb orb-one" aria-hidden="true" />
        <div class="orb orb-two" aria-hidden="true" />
        <div class="glass-profile-card">
          <div class="glass-topbar">
            <span>ANAS.SYSTEMS</span>
            <span class="signal" aria-hidden="true" />
          </div>
          <div class="profile-portrait-wrap">
            <div class="profile-portrait">
              <img :src="profileImage" alt="صورة شخصية" class="profile-image" />
            </div>
          </div>
          <div class="profile-meta">
            <small>FULL STACK DEVELOPER</small>
            <strong>Creative problem solver</strong>
          </div>
          <div class="mini-stats">
            <div><b>01</b><em>DISCOVER</em></div>
            <div><b>02</b><em>ANALYZE</em></div>
            <div><b>03</b><em>BUILD</em></div>
          </div>
        </div>
      </div>
    </section>

    <section class="stats" id="about">
      <div class="shell stat-grid">
        <div><b>ماجستير</b><span>تقنية المعلومات</span></div>
        <div v-for="item in metrics" :key="item.label"><b>{{ item.value }}</b><span>{{ item.label }}</span></div>
      </div>
    </section>

    <section class="block shell">
      <div class="heading">
        <div><span class="kicker">ما أقدمه</span><h2>خدمات مصممة بوضوح وقيمة</h2></div>
      </div>
      <div class="service-grid">
        <article v-for="(service, index) in services" :key="service.number" class="service-card reveal-card" :style="{ animationDelay: `${index * 120}ms` }">
          <span class="service-number">{{ service.number }}</span>
          <h3>{{ service.title }}</h3>
          <p>{{ service.text }}</p>
        </article>
      </div>
    </section>

    <section class="block shell" id="skills">
      <div class="heading">
        <div><span class="kicker">كيف أضيف قيمة</span><h2>خبرة تقنية بفكر تحليلي</h2></div>
      </div>
      <div class="skills">
        <article v-for="(skill,index) in skills" :key="skill[0]" class="skill reveal-card" :style="{ animationDelay: `${index * 120}ms` }">
          <span class="kicker">{{ skill[0] }}</span>
          <h3>{{ skill[1] }}</h3>
          <p>{{ skill[2] }}</p>
        </article>
      </div>
    </section>

    <section class="block shell process-wrap">
      <div class="heading">
        <div><span class="kicker">طريقة العمل</span><h2>من الفكرة إلى التنفيذ</h2></div>
      </div>
      <div class="process-grid">
        <article v-for="(step, index) in processSteps" :key="step.number" class="process-card reveal-card" :style="{ animationDelay: `${index * 140}ms` }">
          <span class="process-number">{{ step.number }}</span>
          <h3>{{ step.title }}</h3>
          <p>{{ step.text }}</p>
        </article>
      </div>
    </section>

    <section class="block work" id="work">
      <div class="shell">
        <div class="heading">
          <div><span class="kicker">مشاريع مختارة</span><h2>أعمال تحل مشكلات حقيقية</h2></div>
        </div>

        <div class="projects">
          <template v-if="projects && projects.length">
            <article v-for="(project,index) in projects" :key="project.id" class="project reveal-card" :style="{ animationDelay: `${index * 150}ms` }">
              <a v-if="project.project_url" :href="project.project_url" class="project-link" target="_blank" rel="noopener noreferrer">
                <figure class="art">
                  <img v-if="project.image_url" :src="project.image_url" loading="lazy" :alt="`صورة مشروع ${project.title}`" />
                  <div v-else class="art-placeholder" aria-hidden="true" />
                  <span class="category">{{ project.category }}</span>
                  <b>{{ String(index+1).padStart(2,'0') }}</b>
                </figure>
                <div class="project-info">
                  <small>{{ project.technologies?.join(' • ') }}</small>
                  <h3>{{ project.title }} <span v-if="project.is_featured" class="badge">مميز</span></h3>
                  <p>{{ project.summary }}</p>
                </div>
              </a>
              <div v-else class="project-card">
                <figure class="art">
                  <img v-if="project.image_url" :src="project.image_url" loading="lazy" :alt="`صورة مشروع ${project.title}`" />
                  <div v-else class="art-placeholder" aria-hidden="true" />
                  <span class="category">{{ project.category }}</span>
                  <b>{{ String(index+1).padStart(2,'0') }}</b>
                </figure>
                <div class="project-info">
                  <small>{{ project.technologies?.join(' • ') }}</small>
                  <h3>{{ project.title }} <span v-if="project.is_featured" class="badge">مميز</span></h3>
                  <p>{{ project.summary }}</p>
                </div>
              </div>
            </article>
          </template>
          <div v-else class="no-projects">
            لا توجد مشاريع منشورة حالياً.
            <Link class="admin-btn" href="/login">إدارة المشاريع</Link>
          </div>
        </div>
      </div>
    </section>

    <section class="contact shell" id="contact">
      <span class="kicker">هل لديك فكرة؟</span>
      <h2>لنبنِ شيئًا يستحق أن يُستخدم.</h2>
      <p>أرحب بمشاريع تطوير المواقع وتحليل الأنظمة والتعاون التقني.</p>
      <a class="btn btn-blue" href="https://wa.me/967781984707?text=%D9%85%D8%B1%D8%AD%D8%A8%D8%A7%D9%8B%20%D8%A3%D8%B1%D9%8A%D8%AF%20%D9%85%D9%86%D9%83%20%D9%85%D8%B2%D9%8A%D8%AF%20%D9%85%D8%B9%D9%84%D9%88%D9%85%D8%A9%20%D9%88%D8%A7%D8%AC%D8%AF%D8%A9%20%D9%85%D8%B4%D8%B1%D9%88%D8%B9" target="_blank" rel="noopener noreferrer">ابدأ المحادثة ←</a>
    </section>
  </main>
  <footer class="footer shell"><span>© 2026 أنس محمد قائد عقلان</span><span>مطور بعناية في اليمن</span></footer>
</template>
