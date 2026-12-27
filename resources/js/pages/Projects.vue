<script setup lang="ts">
import { Head, router, useForm } from "@inertiajs/vue3";
import { FormKit } from "@formkit/vue";
import { ref, shallowRef } from "vue";
import { Button } from "@/components/ui/button";
import type { Project } from "@/types/project";

defineOptions({ layout: { breadcrumbs: [{ title: "Manage Projects", href: "/projects" }] } });
defineProps<{ projects: Project[] }>();
const editing = ref<number | null>(null);
const status = ref("");
const projectForm = shallowRef(
  useForm({
    title: "",
    category: "",
    description: "",
    project_url: "",
    cover: "BG.png" as Project["cover"],
  }),
);

function select(project?: Project) {
  editing.value = project?.id ?? null;
  projectForm.value.reset();
  projectForm.value.clearErrors();
  status.value = "";
  if (project) {
    projectForm.value.title = project.title;
    projectForm.value.category = project.category;
    projectForm.value.description = project.description;
    projectForm.value.project_url = project.project_url ?? "";
    projectForm.value.cover = project.cover;
  }
  window.scrollTo(0, 0);
}

function save() {
  if (projectForm.value.processing) return;
  status.value = "";
  const id = editing.value;
  projectForm.value.submit(id ? "put" : "post", id ? "/projects/" + id : "/projects", {
    onSuccess: () => {
      select();
      status.value = id ? "Project updated." : "Project added.";
    },
  });
}

function remove(project: Project) {
  if (confirm("Delete " + project.title + " permanently?")) {
    router.delete("/projects/" + project.id, {
      onSuccess: () => {
        if (editing.value === project.id) select();
        status.value = "Project deleted.";
      },
    });
  }
}
</script>
<template>
  <Head title="Manage Projects" />
  <main class="mx-auto w-full max-w-6xl p-5 md:p-9">
    <h1 class="text-3xl font-semibold tracking-tight">Manage Projects</h1>
    <p class="my-2 text-sm text-muted-foreground">Saved changes appear on your public portfolio.</p>
    <p role="status" class="text-emerald-600">{{ status }}</p>
    <div class="mt-6 grid items-start gap-7 xl:grid-cols-[2fr_3fr]">
      <section class="rounded-xl border p-5">
        <h2 class="text-lg font-semibold">
          {{ editing ? "Edit project" : "Add project" }}
        </h2>
        <FormKit type="form" :actions="false" @submit="save">
          <FormKit
            v-model="projectForm.title"
            name="title"
            label="Title"
            :errors="projectForm.errors.title ? [projectForm.errors.title] : []"
          />
          <FormKit
            v-model="projectForm.category"
            name="category"
            label="Category or tags"
            placeholder="Design, Print"
            :errors="projectForm.errors.category ? [projectForm.errors.category] : []"
          />
          <FormKit
            v-model="projectForm.description"
            name="description"
            type="textarea"
            rows="4"
            label="Description"
            :errors="projectForm.errors.description ? [projectForm.errors.description] : []"
          />
          <FormKit
            v-model="projectForm.project_url"
            name="project_url"
            label="Project URL (optional)"
            placeholder="https://"
            :errors="projectForm.errors.project_url ? [projectForm.errors.project_url] : []"
          />
          <FormKit
            v-model="projectForm.cover"
            name="cover"
            type="select"
            label="Cover"
            :options="{
              'BG.png': 'Cover 1',
              'BG-2.png': 'Cover 2',
              'BG-3.png': 'Cover 3',
            }"
          />
          <div class="mt-5 flex gap-2">
            <Button type="submit" :disabled="projectForm.processing">{{
              editing ? "Save changes" : "Add Project"
            }}</Button>
            <Button v-if="editing" type="button" variant="outline" @click="select()">
              Cancel
            </Button>
          </div>
        </FormKit>
      </section>
      <section class="min-w-0">
        <h2 class="mb-3 font-semibold">Published ({{ projects.length }})</h2>
        <article
          v-for="project in projects"
          :key="project.id"
          class="mb-3 flex items-center gap-4 rounded-xl border p-4"
        >
          <img
            :src="'/images/' + project.cover"
            alt=""
            class="hidden size-20 rounded-lg object-cover sm:block"
          />
          <div class="min-w-0 flex-1 wrap-anywhere">
            <h3 class="font-semibold">{{ project.title }}</h3>
            <p class="text-sm text-muted-foreground">{{ project.category }}</p>
            <div class="mt-3 flex gap-2">
              <Button
                size="sm"
                variant="outline"
                :disabled="projectForm.processing"
                @click="select(project)"
                >Edit</Button
              >
              <Button
                size="sm"
                variant="ghost"
                class="text-red-600"
                :disabled="projectForm.processing"
                @click="remove(project)"
                >Delete</Button
              >
            </div>
          </div>
        </article>
      </section>
    </div>
  </main>
</template>
<style scoped>
:deep(.formkit-outer) {
  margin-top: 1rem;
  font-size: 0.875rem;
}
:deep(.formkit-input) {
  display: block;
  width: 100%;
  border: 1px solid var(--border);
  border-radius: 0.5rem;
  padding: 0.55rem;
  margin-top: 0.3rem;
  background: var(--background);
}
:deep(.formkit-message) {
  color: #dc2626;
}
</style>
