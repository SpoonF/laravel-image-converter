<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, inject } from 'vue';
import { VueCookies } from 'vue-cookies';

const $cookies = inject<VueCookies>('$cookies');

const files = ref<File[]>([]);
const filesToConvert = ref<string[]>([]);
const fileInput = ref<HTMLInputElement>();
const convertAll = ref<string>('png');
const page = usePage();

const form = useForm<{
    type: string,
    files: File[]
}>({
    type: 'png',
    files: []
});


const fileChange = (event: Event) => {
    if (event.target instanceof HTMLInputElement && event.target.files) {
        Array.from(event.target.files).forEach((file, index) => {
            files.value.push(file);
            filesToConvert.value.push(convertAll.value)
        });
    }
}
const typeChange = (event: Event) => {
    if (event.target instanceof HTMLSelectElement) {
        const value = event.target.value;
        filesToConvert.value?.forEach((val, index) => filesToConvert.value[index] = value);
    }
}

const convertOne = (index: number) => {
    form.type = filesToConvert.value[index];
    form.files = [files.value[index]];

    const formData = new FormData();
    formData.append('type', filesToConvert.value[index]);
    formData.append('file', files.value[index]);

    if (typeof page.props.token == 'string') {
        formData.append('_token', page.props.token);
    }



    fetch('/convertOne', {
        method: "POST",
        body: formData,
    }).then(response => response.text())
        .then(console.log)
        .catch(console.log)

    // form.post('/convertOne',{

    // });
}

</script>

<template>
    <div class="max-w-4xl w-full sm:px-5 mx-auto">
        <form action="/convert" method="post">
            <template v-if="files" v-for="(file, index) in files">
                <div class="w-full border border-zinc-200 rounded-lg p-4 flex justify-between items-center mb-2">
                    <div>{{ file.name }}</div>
                    <div>
                        <select class="border border-zinc-200 rounded-lg p-1 cursor-pointer"
                            v-model="filesToConvert[index]">
                            <option value="png">PNG</option>
                            <option value="jpeg">JPEG</option>
                            <option value="webp">WEBP</option>
                            <option value="avif">AVIF</option>
                        </select>
                    </div>
                    <div>
                        <button type="button" class="border border-zinc-200 rounded-lg cursor-pointer p-2"
                            @click="convertOne(index)">Конвертировать</button>
                    </div>
                </div>
            </template>
            <div class="w-full border border-zinc-200 rounded-lg p-4 flex justify-between items-center mb-2">
                <div>
                    <select class="border border-zinc-200 rounded-lg p-1 cursor-pointer" name="typeAll" id="typeAll"
                        @change="typeChange" v-modal="convertAll">
                        <option value="png">PNG</option>
                        <option value="jpeg">JPEG</option>
                        <option value="webp">WEBP</option>
                        <option value="avif">AVIF</option>
                    </select>
                </div>
                <div>
                    <button class="border border-zinc-200 rounded-lg cursor-pointer p-2">Конвертировать всё</button>
                </div>
            </div>

            <div>
                <input ref="fileInput" class="hidden" type="file" name="file[]" id="file" @change="fileChange" multiple>
                <button type="button" class="border border-zinc-200 rounded-lg cursor-pointer p-2"
                    @click="fileInput?.click()">Добавить
                    файлы</button>
            </div>
        </form>
    </div>
</template>
