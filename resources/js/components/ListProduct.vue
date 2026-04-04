<template>
    <main class="col-span-1 md:col-span-9 p-6 md:p-16" v-if="auth.user">
        <header
            class="mb-8 md:mb-10 border-b border-gray-100 pb-6 flex flex-col md:flex-row md:justify-between md:items-end gap-4"
        >
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">
                    刊登新商品
                </h1>
                <p class="text-xs text-gray-400 mt-2">
                    填寫以下資訊以在商城上架您的物品
                </p>
            </div>
        </header>

        <div class="max-w-2xl space-y-6 md:space-y-8">
            <div
                class="flex flex-col md:flex-row items-start md:items-center gap-4 md:gap-8 mb-4"
            >
                <label class="w-24 text-sm font-bold text-gray-500"
                    >商品圖片</label
                >
                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-4">
                        <input
                            type="file"
                            ref="productImageInput"
                            class="hidden"
                            accept="image/*"
                            multiple
                            @change="OnProductImageChange"
                        />

                        <draggable
                            v-model="productImages"
                            item-key="index"
                            class="flex flex-wrap items-center gap-4"
                            ghost-class="opacity-50"
                        >
                            <template #item="{ element, index }">
                                <div
                                    class="relative w-20 h-20 md:w-24 md:h-24 rounded-lg border border-gray-200 overflow-hidden group cursor-move"
                                >
                                    <img
                                        :src="element.url"
                                        class="w-full h-full object-cover"
                                    />
                                    <button
                                        @click.stop="RemoveImage(index)"
                                        class="absolute top-0 right-0 bg-red-500 text-white w-5 h-5 flex items-center justify-center rounded-bl-lg opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer"
                                    >
                                        ✕
                                    </button>
                                </div>
                            </template>
                        </draggable>

                        <div
                            class="w-20 h-20 md:w-24 md:h-24 rounded-lg bg-gray-50 border-2 border-dashed border-gray-200 flex flex-col items-center justify-center cursor-pointer transition-all hover:border-[#BF0000] hover:bg-gray-100"
                            @click="$refs.productImageInput.click()"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-8 w-8 text-gray-300"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 4v16m8-8H4"
                                />
                            </svg>
                            <span class="text-[10px] text-gray-400 mt-1"
                                >上傳圖片</span
                            >
                        </div>
                    </div>
                    <p
                        v-if="errorMessages.images"
                        class="text-xs text-[#BF0000] mt-2 font-medium"
                    >
                        ⚠️ {{ errorMessages.images }}
                    </p>
                </div>
            </div>

            <div
                v-for="field in fields"
                :key="field.key"
                class="flex flex-col md:flex-row md:items-center gap-2 md:gap-8"
            >
                <label class="w-24 text-sm font-bold text-gray-500">{{
                    field.label
                }}</label>
                <div class="flex-1">
                    <input
                        :type="field.type"
                        v-model="productForm[field.key]"
                        class="w-full border-b border-gray-200 focus:border-[#BF0000] outline-none py-2 transition text-gray-800"
                        :placeholder="field.placeholder"
                        @input="delete errorMessages[field.key]"
                    />
                    <p
                        v-if="errorMessages[field.key]"
                        class="text-xs text-[#BF0000] mt-1 font-medium"
                    >
                        {{ errorMessages[field.key] }}
                    </p>
                </div>
            </div>

            <div
                class="flex flex-col md:flex-row md:items-center gap-2 md:gap-8"
            >
                <label class="w-24 text-sm font-bold text-gray-500"
                    >商品分類</label
                >
                <div class="flex-1">
                    <el-cascader
                        v-model="productForm.category_id"
                        :options="categories"
                        :props="categoryProps"
                        placeholder="請選擇分類"
                        class="w-full"
                        clearable
                        filterable
                        @change="delete errorMessages.category_id"
                    />
                    <p
                        v-if="errorMessages.category_id"
                        class="text-xs text-[#BF0000] mt-1 font-medium"
                    >
                        {{ errorMessages.category_id }}
                    </p>
                </div>
            </div>

            <div class="flex flex-col md:flex-row gap-2 md:gap-8">
                <label class="w-24 text-sm font-bold text-gray-500 pt-2"
                    >商品描述</label
                >
                <div class="flex-1">
                    <div
                        class="border border-gray-100 rounded-sm overflow-hidden focus-within:border-[#BF0000] transition"
                        :class="{
                            'border-[#BF0000]': errorMessages.description,
                        }"
                    >
                        <Toolbar
                            :editor="editorRef"
                            :defaultConfig="toolbarConfig"
                            mode="default"
                            style="border-bottom: 1px solid #f1f1f1"
                        />
                        <Editor
                            v-model="productForm.description"
                            :defaultConfig="editorConfig"
                            mode="default"
                            style="height: 300px; overflow-y: hidden"
                            @onCreated="handleCreated"
                            @onChange="delete errorMessages.description"
                        />
                    </div>
                    <p
                        v-if="errorMessages.description"
                        class="text-xs text-[#BF0000] mt-1 font-medium"
                    >
                        {{ errorMessages.description }}
                    </p>
                </div>
            </div>

            <div class="pt-6 md:pt-10 flex flex-col items-center gap-4">
                <p
                    v-if="Object.keys(errorMessages).length > 0"
                    class="text-sm text-[#BF0000] font-bold animate-pulse"
                >
                    請檢查以上欄位是否填寫正確
                </p>
                <div
                    class="flex flex-col md:flex-row gap-4 w-full justify-center"
                >
                    <button
                        @click="HandleCreateProduct"
                        class="w-full md:w-auto bg-[#BF0000] text-white px-12 py-4 md:py-3 rounded-sm font-bold hover:bg-[#990000] transition-all shadow-md active:scale-95 cursor-pointer"
                    >
                        {{ editMode ? "更新商品" : "立即刊登商品" }}
                    </button>
                </div>
            </div>
        </div>

        <Transition name="fade">
            <div
                v-show="isSuccessModalOpen"
                class="fixed inset-0 z-[200] flex items-center justify-center p-4"
            >
                <div
                    class="absolute inset-0 bg-black/60 backdrop-blur-sm"
                    @click="ModalCancel"
                ></div>
                <div
                    class="relative w-full max-w-md bg-white rounded-lg shadow-2xl p-6 md:p-8 text-center"
                >
                    <div
                        class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-10 w-10"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="3"
                                d="M5 13l4 4L19 7"
                            />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">
                        {{ editMode ? "更新成功" : "刊登成功" }}
                    </h3>
                    <p class="text-gray-400 mb-8">
                        {{
                            editMode
                                ? "您的商品已更新成功!"
                                : "您的商品已成功上架，現在可以在商城中查看了。"
                        }}
                    </p>
                    <div
                        class="flex flex-col md:flex-row gap-4 mt-8 justify-center items-center"
                    >
                        <router-link
                            to="/admin/product/management"
                            class="w-full md:w-auto"
                        >
                            <button
                                class="w-full md:w-[160px] py-3 bg-white border border-gray-200 text-gray-600 rounded-sm font-bold hover:bg-gray-50 transition-colors cursor-pointer"
                            >
                                管理商品
                            </button>
                        </router-link>

                        <button
                            v-if="!editMode"
                            @click="CreateNextProduct"
                            class="w-full md:w-[160px] py-3 bg-[#BF0000] text-white rounded-sm font-bold shadow-lg hover:bg-[#990000] transition-transform active:scale-95 cursor-pointer"
                        >
                            繼續刊登
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </main>
</template>

<script setup>
//#region textarea編輯套件
import { i18nAddResources, i18nChangeLanguage } from "@wangeditor/editor";
import "@wangeditor/editor/dist/css/style.css";
import { Editor, Toolbar } from "@wangeditor/editor-for-vue";
i18nAddResources("zh-TW", {
    header: {
        title: "標題",
        text: "標題",
    },
    textStyle: {
        bold: "粗體",
        underline: "底線",
        italic: "斜體",
        clear: "清除格式",
    },
    fontSize: {
        default: "預設大小",
        title: "字體大小",
    },
    color: {
        color: "字體顏色",
        bgColor: "字體背景顏色",
    },
    listModule: {
        unOrderedList: "圓點條列式",
        orderedList: "數字條列式",
    },
    justify: {
        left: "字體靠左",
        center: "字體置中",
        right: "字體靠右",
    },
    link: {
        insert: "插入連結",
    },
});
i18nChangeLanguage("zh-TW");
//#endregion
import {
    onMounted,
    reactive,
    ref,
    shallowRef,
    onBeforeUnmount,
    watch,
} from "vue";
import { AuthStore } from "../store/auth";
import axios from "axios";
import draggable from "vuedraggable";
import { useRoute } from "vue-router";
import router from "../router";

const auth = AuthStore();
const route = useRoute();

//#region Error訊息
const errorMessages = reactive({});
const FormatValidation = () => {
    // 每次點擊前先清空錯誤
    Object.keys(errorMessages).forEach((key) => delete errorMessages[key]);
    // console.log("FormatValidation");
    if (productImages.value.length === 0)
        errorMessages.images = "請至少上傳一張圖片";
    if (!productForm.title) errorMessages.title = "請輸入商品名稱";
    if (!productForm.price) errorMessages.price = "請輸入商品售價";
    if (!productForm.stock) errorMessages.stock = "請輸入商品庫存";
    if (!productForm.category_id) errorMessages.category_id = "請選擇商品分類";
    if (productForm.description === "<p><br></p>" || !productForm.description)
        errorMessages.description = "請輸入商品描述";

    if (Object.keys(errorMessages).length > 0) return false;

    return true;
};
//#endregion

//#region 商品描述
// 編輯器實例，必須用 shallowRef
const editorRef = shallowRef();
// 工具欄配置：可以自定義要顯示哪些按鈕
const toolbarConfig = {
    toolbarKeys: [
        "headerSelect",
        "fontSize",
        "bold",
        "underline",
        "italic",
        "color",
        "bgColor",
        "|",
        "bulletedList",
        "numberedList",
        "justifyLeft",
        "justifyCenter",
        "justifyRight",
        "insertLink",
        "clearStyle",
    ],
};
const editorConfig = {
    placeholder: "請詳細描述商品的狀況、規格、保固等資訊...",
};
const handleCreated = (editor) => {
    editorRef.value = editor; // 記錄下 editor 實例
};
// 組件銷毀時，也及時銷毀編輯器
onBeforeUnmount(() => {
    const editor = editorRef.value;
    if (editor == null) return;
    editor.destroy();
});
//#endregion

//#region 分類
const categories = ref([]);
const categoryProps = {
    value: "id", // 選中後要存進資料庫的值
    label: "name",
    children: "childrens",
    emitPath: false,
};
//#endregion

//#region 商品圖片
const productImages = ref([]);

const OnProductImageChange = (e) => {
    const files = Array.from(e.target.files);

    files.forEach((file) => {
        if (productImages.value.length >= 5) {
            alert("最多只能上傳5張圖片");
            return;
        }

        // 產生預覽網址
        const reader = new FileReader();
        reader.onload = (e) => {
            productImages.value.push({
                url: e.target.result,
                file,
            });
        };
        reader.readAsDataURL(file);
    });

    delete errorMessages.images;
    e.target.value = "";
};
const RemoveImage = (index) => {
    const target = productImages.value[index];
    // 如果這張圖有 ID (代表它是從後端撈回來的舊圖)
    if (target && target.id) {
        deletedImageIds.value.push(target.id);
    }
    productImages.value.splice(index, 1);
    // 如果是編輯模式，productFiles 可能跟 previewUrls 長度不一致，需謹慎處理
    if (productFiles.value[index]) {
        productFiles.value.splice(index, 1);
    }
};
//#endregion

//#region 刊登邏輯
const productForm = reactive({
    title: "",
    price: "",
    stock: "",
    description: "",
    category_id: 0,
});
const fields = reactive([
    {
        label: "商品名稱",
        key: "title",
        type: "text",
        placeholder: "請輸入商品名稱",
    },
    {
        label: "商品售價",
        key: "price",
        type: "number",
        placeholder: "請輸入售價 (TWD)",
    },
    {
        label: "庫存數量",
        key: "stock",
        type: "number",
        placeholder: "請輸入現貨數量",
    },
]);

const HandleCreateProduct = async () => {
    if (!FormatValidation()) return;

    // 處理圖片
    const formData = new FormData();
    productImages.value.forEach((item, index) => {
        if (item.file) {
            // 新上傳的檔案
            formData.append("images[]", item.file);
            formData.append("images_sort[]", index);
        } else if (item.id) {
            // 原本在資料庫的舊圖
            formData.append("existing_images[]", item.id);
            formData.append("existing_sort[]", index);
        }
    });
    deletedImageIds.value.forEach((id) => {
        formData.append("deleted_images[]", id);
    });

    // 處理其他欄位
    formData.append("title", productForm.title);
    formData.append("price", productForm.price);
    formData.append("stock", productForm.stock);
    formData.append("category_id", productForm.category_id);
    formData.append("description", productForm.description);

    // if (editMode.value) {

    // }
    formData.append("_method", "PUT");

    try {
        // 注意：更新商品建議用 POST 並帶上 _method: 'PUT'，因為 FormData 不支援原生 PUT
        const url = editMode.value
            ? `/api/store_or_update_product/${route.params.id}`
            : "/api/store_or_update_product";
        // console.log("送出", formData);
        await axios.post(url, formData, {
            headers: {
                Authorization: `${auth.token_type} ${auth.token}`,
            },
        });
        isSuccessModalOpen.value = true;
    } catch (err) {
        alert(
            Object.values(err.response.data.errors)
                .flat()
                .map((msg) => msg.replace("。", ""))
                .join("、"),
        );
    }
};
//#endregion

//#region success modal
const isSuccessModalOpen = ref(false);
const CreateNextProduct = () => {
    isSuccessModalOpen.value = false;
    productForm.title = "";
    productForm.price = "";
    productForm.stock = "";
    productForm.description = "";
    productForm.category_id = 0;
    productImages.value = [];
};
const ModalCancel = () => {
    if (editMode.value) {
        router.push("/admin/product/management");
    }
    CreateNextProduct();
};
//#endregion

//#region 更新區塊
const editMode = ref(false);
const deletedImageIds = ref([]);
//#endregion

watch(
    () => route.path,
    () => {
        if (!route.path.includes("edit")) CreateNextProduct();
    },
);

onMounted(async () => {
    try {
        const res = await axios.get("/api/categories");
        categories.value = res.data.categories;
    } catch (err) {
        console.log(err);
    }

    if (!route.path.includes("edit")) {
        editMode.value = false;
        return;
    }

    editMode.value = true;

    try {
        const res = await axios.get(`/api/products/${route.params.id}`, {
            headers: {
                Authorization: `${auth.token_type} ${auth.token}`,
            },
        });

        const product = res.data;
        productForm.title = product.title;
        productForm.price = product.price;
        productForm.stock = product.stock;
        productForm.category_id = product.category_id;
        productForm.description = product.description;

        if (product.images && product.images.length > 0) {
            productImages.value = product.images.map((img) => ({
                id: img.id,
                url: `/storage/${img.path}`,
            }));
        }

        console.log(productImages.value);
    } catch (err) {
        console.log(err);
    }
});
</script>

<style scoped>
/* 深度修改編輯器樣式，使其更符合你的設計感 */
:deep(.w-e-toolbar) {
    background-color: #f9fafb !important;
}
:deep(.w-e-text-container) {
    background-color: transparent !important;
}
/* 使用 :deep 穿透組件，強制還原編輯器內的標題大小 */
:deep(.w-e-text-container [data-slate-editor] h1) {
    font-size: 2em;
    font-weight: bold;
    display: block;
}
:deep(.w-e-text-container [data-slate-editor] h2) {
    font-size: 1.5em;
    font-weight: bold;
    display: block;
}
:deep(.w-e-text-container [data-slate-editor] h3) {
    font-size: 1.25em;
    font-weight: bold;
    display: block;
}
:deep(.w-e-text-container [data-slate-editor] h4) {
    font-size: 1em;
    font-weight: bold;
    display: block;
}
:deep(.w-e-text-container [data-slate-editor] ul) {
    list-style-type: disc;
    padding-left: 20px;
}
:deep(.w-e-text-container [data-slate-editor] ol) {
    list-style-type: decimal;
    padding-left: 20px;
}
</style>
