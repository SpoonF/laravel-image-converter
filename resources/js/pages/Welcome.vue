<script setup lang="ts">
import { convert, download } from '@/actions/App/Http/Controllers/MainController';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { useForm } from 'laravel-precognition-vue';
import { ref, watch } from 'vue';

const files = ref<{
    index: number,
    type: string,
    file: File,
    downloadLink: string | undefined
}[]>([]);
const fileInput = ref<HTMLInputElement>();
const typeOfAll = ref<string>('png');


const form = useForm<{
    type: string,
    files: File[]
}>('post', convert().url, {
    type: 'png',
    files: []
});


const fileChange = (event: Event) => {
    if (event.target instanceof HTMLInputElement && event.target.files) {
        Array.from(event.target.files).forEach((file, index) => {
            files.value.push({
                index: index,
                type: typeOfAll.value,
                file: file,
                downloadLink: undefined,
            });
        });
    }
}


const singleClickHandler = (index: number) => {
    form.type = files.value[index].type;
    form.files.push(files.value[index].file);

    form.submit().then((response: any) => {
        if (response.status === 200) {
            console.log(response.data);
            files.value[index].downloadLink = download(`${response.data.hash}.${files.value[index].type}`).url;
        }
    }).catch(console.log)

}
const multipleClickHandler = () => {

}

watch(typeOfAll, async (newType) => {
    files.value.forEach(file => file.type = newType);
})

</script>

<template>
    <div class="max-w-4xl w-full sm:px-5 mx-auto">
        <form action="/convert" method="post">
            <template v-if="files" v-for="(file, index) in files">
                <div class="w-full border border-zinc-200 rounded-lg p-4 flex justify-between items-center mb-2">
                    <div>{{ file.file.name }}</div>
                    <div>
                        <select class="border border-zinc-200 rounded-lg p-1 cursor-pointer" v-model="file.type">
                            <option value="png">PNG</option>
                            <option value="jpeg">JPEG</option>
                            <option value="webp">WEBP</option>
                            <option value="avif">AVIF</option>
                        </select>
                    </div>
                    <div>
                        <button type="button" v-if="!file.downloadLink"
                            class="border border-zinc-200 rounded-lg cursor-pointer p-2"
                            @click="singleClickHandler(index)">Конвертировать</button>
                        <a type="button" v-else class="border border-zinc-200 rounded-lg cursor-pointer p-2"
                            :href="file.downloadLink" :download="true">Скачать</a>
                    </div>
                </div>
            </template>
            <div class="w-full border border-zinc-200 rounded-lg p-4 flex justify-between items-center mb-2">
                <div>
                    <select class="border border-zinc-200 rounded-lg p-1 cursor-pointer" name="typeOfAll" id="typeOfAll"
                        v-model="typeOfAll">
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
                    @click="fileInput?.click()">Добавить файлы</button>
            </div>
        </form>
    </div>
</template>
