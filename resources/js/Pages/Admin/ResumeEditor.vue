<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ resume: Object });
// expose `resume` variable for template/runtime (avoids ReferenceError if template uses it)
const resume = props.resume;

const form = useForm({
  title: (props.resume && props.resume.title) || '',
  published: (props.resume && props.resume.published) || false,
  content: (props.resume && props.resume.content) || [],
});

const profileImage = ref(null);
const resumePdf = ref(null);
const profileImageUrl = ref('');
const resumePdfUrl = ref('');
const fieldFiles = ref({});

watch(profileImage, (v) => {
  if (v && v instanceof File) {
    try { profileImageUrl.value = URL.createObjectURL(v); } catch (e) { profileImageUrl.value = ''; }
  } else {
    profileImageUrl.value = '';
  }
});

watch(resumePdf, (v) => {
  if (v && v instanceof File) {
    try { resumePdfUrl.value = URL.createObjectURL(v); } catch (e) { resumePdfUrl.value = ''; }
  } else {
    resumePdfUrl.value = '';
  }
});

// computed preview object to feed the preview renderer
const previewResume = computed(() => ({
  title: form.title,
  published: form.published,
  content: form.content,
  profile_image_url: profileImageUrl.value,
  resume_pdf_url: resumePdfUrl.value,
}));

function displayValue(field) {
  if (!field) return '';
  if (field.file) return field.file;
  if (Array.isArray(field.value)) return field.value;
  if (field.multiple && typeof field.value === 'string') {
    return field.value.split(/\r?\n/).map(s => s.trim()).filter(Boolean);
  }
  return field.value || field.details || '';
}

function onFieldFileChange(section, field, file) {
  if (!file) return;
  const key = `field_file_${field.id}_${Date.now()}`;
  // mark field to reference this uploaded file key
  field.file_key = key;
  field.file_name = file.name;
  // clear textual value when a file is attached
  field.value = '';
  // if there was an existing file URL, remove it so preview shows the new one
  if (field.file) delete field.file;
  fieldFiles.value[key] = file;
}

function removeAttachedFile(field) {
  // clear any existing file reference and staged uploads
  if (field.file) delete field.file;
  if (field.file_name) delete field.file_name;
  if (field.file_key) {
    // remove from staged files map if present
    delete fieldFiles.value[field.file_key];
    delete field.file_key;
  }
}

function addSection() {
  form.content.push({
    id: Date.now(),
    title: 'قسم جديد',
    fields: [],
  });
}

function addField(section) {
  section.fields.push({ id: Date.now(), label: 'حقل جديد', name: '', type: 'text', details: '' });
}

function makeRepeatable(section) {
  if (!section.items) {
    section.templateFields = JSON.parse(JSON.stringify(section.fields || []));
    section.items = [];
    // clear top-level fields to avoid duplication
    section.fields = [];
  }
}

function addItem(section) {
  const template = (section.templateFields && JSON.parse(JSON.stringify(section.templateFields))) || [];
  // ensure unique ids
  const item = {
    id: Date.now(),
    fields: template.map(f => ({ ...f, id: Date.now() + Math.floor(Math.random() * 1000), value: f.value || '' })),
  };
  section.items.push(item);
}

function removeItem(section, idx) { section.items.splice(idx, 1); }

function removeSection(index) { form.content.splice(index, 1); }
function removeField(section, idx) { section.fields.splice(idx, 1); }

function save() {
  if (profileImage && profileImage.value) {
    form.profile_image = profileImage.value;
  }
  if (resumePdf && resumePdf.value) {
    form.resume_pdf = resumePdf.value;
  }

  // attach any per-field files
  Object.keys(fieldFiles.value || {}).forEach(key => {
    form[key] = fieldFiles.value[key];
  });

  // normalize multiple fields: split by newline into array
  (form.content || []).forEach(section => {
    if (section.items && Array.isArray(section.items)) {
      section.items.forEach(item => {
        (item.fields || []).forEach(f => {
          if (f.multiple && typeof f.value === 'string') {
            f.value = f.value.split(/\r?\n/).map(s => s.trim()).filter(Boolean);
          }
        });
      });
    }

    (section.fields || []).forEach(f => {
      if (f.multiple && typeof f.value === 'string') {
        f.value = f.value.split(/\r?\n/).map(s => s.trim()).filter(Boolean);
      }
    });
  });

  form.post('/admin/resume');
}
</script>

<template>
  <Head title="تحرير السيرة" />
  <main class="shell">
    <div class="heading"><h2>إعدادات السيرة الذاتية</h2></div>
    <div class="card">
      <label>العنوان
        <input v-model="form.title" />
      </label>
      <label>منشور؟ <input type="checkbox" v-model="form.published" /></label>

      <div class="sections">
        <h3>الأقسام</h3>
        <div class="media-uploads">
          <label>صورة شخصية
            <input type="file" @change="e => profileImage.value = e.target.files[0]" />
          </label>
          <label>ملف PDF للسيرة
            <input type="file" accept="application/pdf" @change="e => resumePdf.value = e.target.files[0]" />
          </label>
        </div>
        <div v-for="(section, sidx) in form.content" :key="section.id" class="section">
          <input v-model="section.title" />
          <button type="button" @click="removeSection(sidx)">حذف القسم</button>
          <div class="fields">
            <div v-if="!section.items">
              <div v-for="(field, idx) in section.fields" :key="field.id" class="field">
                <input v-model="field.label" placeholder="اسم الحقل" />
                <input v-model="field.name" placeholder="name (slug)" />
                <select v-model="field.type">
                  <option value="text">نص</option>
                  <option value="textarea">نص طويل</option>
                  <option value="date">تاريخ</option>
                  <option value="number">رقم</option>
                  <option value="link">رابط</option>
                </select>
                <label><input type="checkbox" v-model="field.multiple" /> قابل للتكرار</label>
                <input v-model="field.details" placeholder="تفاصيل/وصف" />
                <template v-if="field.multiple">
                  <textarea v-model="field.value" placeholder="أدخل قيمة في كل سطر"></textarea>
                </template>
                <template v-else>
                  <input v-model="field.value" placeholder="القيمة" />
                </template>
                <div class="field-file">
                  <label>رفع ملف (اختياري)
                    <input type="file" @change="e => onFieldFileChange(section, field, e.target.files[0])" />
                  </label>
                  <div v-if="field.file_name" class="small">ملف مرفق: {{ field.file_name }}</div>
                  <div v-if="field.file" class="small">
                    رابط مرفق: <a :href="field.file" target="_blank">عرض</a>
                    <button type="button" @click.prevent="removeAttachedFile(field)">حذف الملف</button>
                  </div>
                </div>
                <button type="button" @click="removeField(section, idx)">حذف</button>
              </div>
              <button type="button" @click="addField(section)">أضف حقل</button>
              <button type="button" @click="makeRepeatable(section)">اجعل هذا القسم قابلًا للتكرار</button>
            </div>

            <div v-else class="section-items">
              <h4>عناصر القسم</h4>
              <div v-for="(item, itidx) in section.items" :key="item.id" class="section-item">
                  <div v-for="(field, fidx) in item.fields" :key="field.id" class="item-field">
                  <input v-model="field.label" placeholder="اسم الحقل" />
                  <input v-model="field.name" placeholder="name (slug)" />
                  <select v-model="field.type">
                    <option value="text">نص</option>
                    <option value="textarea">نص طويل</option>
                    <option value="date">تاريخ</option>
                    <option value="number">رقم</option>
                    <option value="link">رابط</option>
                  </select>
                  <label><input type="checkbox" v-model="field.multiple" /> قابل للتكرار</label>
                  <input v-model="field.details" placeholder="تفاصيل/وصف" />
                  <template v-if="field.multiple">
                    <textarea v-model="field.value" placeholder="أدخل قيمة في كل سطر"></textarea>
                  </template>
                  <template v-else>
                    <input v-model="field.value" placeholder="القيمة" />
                  </template>
                  <div class="field-file">
                    <label>رفع ملف (اختياري)
                      <input type="file" @change="e => onFieldFileChange(section, field, e.target.files[0])" />
                    </label>
                    <div v-if="field.file_name" class="small">ملف مرفق: {{ field.file_name }}</div>
                    <div v-if="field.file" class="small">
                      رابط مرفق: <a :href="field.file" target="_blank">عرض</a>
                      <button type="button" @click.prevent="removeAttachedFile(field)">حذف الملف</button>
                    </div>
                  </div>
                </div>
                <button type="button" @click="removeItem(section, itidx)">حذف العنصر</button>
              </div>
              <button type="button" @click="addItem(section)">أضف عنصر</button>
            </div>
          </div>
        </div>
        <button type="button" @click="addSection">أضف قسم</button>
      </div>

      <div class="actions">
        <button @click.prevent="save">حفظ</button>
        <Link class="admin-btn" href="/admin">عودة للوحة</Link>
      </div>
      
      <!-- Live Preview -->
      <section class="card preview-card">
        <div class="heading"><h2>معاينة السيرة (العميل يرى)</h2></div>
        <div class="preview-grid">
          <div class="preview-main">
            <div v-if="previewResume && previewResume.content && Array.isArray(previewResume.content) && previewResume.content.length">
              <section v-for="(section, sidx) in previewResume.content" :key="section.id" class="resume-section">
                <h3>{{ section.title }}</h3>
                <div class="section-fields">
                  <div v-if="section.items && section.items.length">
                    <div v-for="(item, itidx) in section.items" :key="item.id" class="resume-item">
                      <h4 v-if="section.items.length > 1">{{ section.title }} {{ itidx + 1 }}</h4>
                      <div v-for="(field, idx) in item.fields" :key="field.id" class="resume-field">
                        <component :is="field.type === 'textarea' ? 'div' : 'p'">
                          <strong v-if="field.label">{{ field.label }}:</strong>
                          <template v-if="Array.isArray(displayValue(field))">
                            <ul>
                              <li v-for="(val, vi) in displayValue(field)" :key="vi">{{ val }}</li>
                            </ul>
                          </template>
                          <template v-else>{{ displayValue(field) }}</template>
                        </component>
                      </div>
                    </div>
                  </div>
                  <div v-else>
                    <div v-for="(field, idx) in section.fields" :key="field.id" class="resume-field">
                      <template v-if="field.type === 'text'">
                        <p><strong>{{ field.label }}:</strong>
                          <template v-if="Array.isArray(displayValue(field))">
                            <span v-for="(val, i) in displayValue(field)" :key="i">{{ val }}<span v-if="i < displayValue(field).length-1">, </span></span>
                          </template>
                          <template v-else>{{ displayValue(field) }}</template>
                        </p>
                      </template>
                      <template v-else-if="field.type === 'textarea'">
                        <div><strong>{{ field.label }}</strong><p>{{ displayValue(field) }}</p></div>
                      </template>
                      <template v-else-if="field.type === 'link'">
                        <p><strong>{{ field.label }}:</strong> <a :href="displayValue(field)" target="_blank" rel="noopener">{{ displayValue(field) }}</a></p>
                      </template>
                      <template v-else>
                        <p><strong>{{ field.label }}:</strong> {{ displayValue(field) }}</p>
                      </template>
                    </div>
                  </div>
                </div>
              </section>
            </div>
            <div v-else>
              <p>لا يوجد محتوى لعرضه بعد.</p>
            </div>
          </div>

          <aside class="preview-side">
            <div class="glass-profile-card">
              <div class="profile-portrait-wrap">
                <div class="profile-portrait">
                  <img v-if="previewResume.profile_image_url" :src="previewResume.profile_image_url" alt="profile" />
                </div>
              </div>
              <div class="profile-meta">
                <strong>{{ form.title || 'السيرة' }}</strong>
                <small v-if="previewResume.resume_pdf_url"><a :href="previewResume.resume_pdf_url" target="_blank">تحميل السيرة (PDF)</a></small>
              </div>
            </div>
          </aside>
        </div>
      </section>
    </div>
  </main>
</template>


