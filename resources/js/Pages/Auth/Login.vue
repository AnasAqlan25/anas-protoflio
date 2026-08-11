<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
const form = useForm({ email: '', password: '', remember: false });
const submit = () => form.post('/login');
</script>

<template>
  <Head title="تسجيل الدخول" />
  <main class="auth-page shell">
    <Link href="/">← العودة للموقع</Link>
    <form class="card login-card" @submit.prevent="submit">
      <span class="kicker">الإدارة</span><h1>تسجيل الدخول</h1><p>أدخل بيانات مدير البورتفوليو.</p>
      <label class="field">البريد الإلكتروني<input v-model="form.email" type="email" required /></label>
      <p v-if="form.errors.email" class="errors">{{ form.errors.email }}</p>
      <label class="field">كلمة المرور<input v-model="form.password" type="password" required /></label>
      <label><input v-model="form.remember" type="checkbox" /> تذكرني</label>
      <button class="btn btn-blue" style="width:100%;margin-top:20px" :disabled="form.processing">دخول</button>
    </form>
  </main>
</template>
