<template>
    <div class="min-h-screen bg-gray-50 p-4 md:p-8 font-sans">
        <!-- 頂部標題區 -->
        <div
            class="max-w-5xl mx-auto mb-6 flex items-center justify-between border-b-2 border-[#bf0000] pb-2"
        >
            <h1 class="text-2xl font-bold text-[#333]">
                商品類別管理
                <span class="text-sm font-normal text-gray-500 ml-2"
                    >Category Management</span
                >
            </h1>
            <button
                @click="SwitchToTopCat"
                class="cursor-pointer bg-[#bf0000] hover:bg-[#a00000] text-white px-4 py-2 rounded shadow transition duration-200 text-sm flex items-center"
            >
                切換為頂層節點
            </button>
        </div>

        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- 左側：分類樹狀結構視圖 -->
            <div class="lg:col-span-2 space-y-4">
                <div
                    class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden"
                >
                    <div
                        class="bg-gray-100 px-4 py-3 border-b border-gray-200 flex justify-between items-center"
                    >
                        <span class="font-bold text-gray-700"
                            >分類層級預覽</span
                        >
                    </div>

                    <!-- 樹狀結構開始 -->
                    <div class="p-4">
                        <CategoryReader
                            v-for="category in fetchedCategories"
                            :key="category.id"
                            :category="category"
                        />
                    </div>
                </div>
            </div>

            <!-- 右側：新增/編輯表單 -->
            <div class="lg:col-span-1">
                <div
                    class="bg-white rounded-lg shadow-md border-t-4 border-[#bf0000] sticky top-8"
                >
                    <div class="p-6">
                        <h3
                            class="text-lg font-bold text-gray-800 mb-4 flex items-center"
                        >
                            <svg
                                class="w-5 h-5 mr-2 text-[#bf0000]"
                                fill="currentColor"
                                viewBox="0 0 20 20"
                            >
                                <path
                                    d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"
                                ></path>
                            </svg>
                            {{ form[manageMode].title }}
                        </h3>

                        <div class="space-y-4">
                            <!-- 上層類別顯示 -->
                            <div>
                                <label
                                    class="block text-sm font-bold text-gray-700 mb-1"
                                    >{{ form[manageMode].label_1 }}</label
                                >
                                <div
                                    class="bg-gray-50 border border-gray-200 text-gray-600 px-3 py-2 rounded text-sm"
                                >
                                    {{ form[manageMode].input_1_placeholder }}
                                </div>
                            </div>

                            <!-- 類別名稱 -->
                            <div
                                v-if="
                                    form[manageMode].label_2 &&
                                    form[manageMode].input_2_placeholder
                                "
                            >
                                <label
                                    class="block text-sm font-bold text-gray-700 mb-1"
                                    >{{ form[manageMode].label_2 }}
                                </label>
                                <input
                                    v-model="newCategory.name"
                                    type="text"
                                    :placeholder="
                                        form[manageMode].input_2_placeholder
                                    "
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-1 focus:ring-[#bf0000] focus:border-[#bf0000] outline-none transition"
                                />
                            </div>

                            <div v-if="form[manageMode].current_sort_label">
                                <label
                                    class="block text-sm font-bold text-gray-700 mb-1"
                                    >{{
                                        form[manageMode].current_sort_label
                                    }}</label
                                >
                                <div
                                    class="bg-gray-50 border border-gray-200 text-gray-600 px-3 py-2 rounded text-sm"
                                >
                                    {{ form[manageMode].current_sort }}
                                </div>
                            </div>

                            <!-- 排序權重 -->
                            <div v-if="form[manageMode].label_3">
                                <label
                                    class="block text-sm font-bold text-gray-700 mb-1"
                                    >{{ form[manageMode].label_3 }}</label
                                >
                                <input
                                    v-model="newCategory.sort_order"
                                    type="number"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-1 focus:ring-[#bf0000] outline-none"
                                />
                                <p class="text-xs text-gray-400 mt-1">
                                    數字越大越下面，0為最上方
                                </p>
                            </div>

                            <!-- 啟用狀態 -->
                            <div
                                class="flex items-center"
                                v-if="form[manageMode].activeNewCat"
                            >
                                <input
                                    v-model="activeNewCat"
                                    type="checkbox"
                                    id="status"
                                    class="w-4 h-4 text-[#bf0000] border-gray-300 rounded focus:ring-[#bf0000]"
                                    checked
                                />
                                <label
                                    for="status"
                                    class="ml-2 text-sm text-gray-700"
                                    >立即啟用此類別</label
                                >
                            </div>

                            <div class="flex flex-col gap-2 items-center">
                                <button
                                    @click="form[manageMode].button_action"
                                    class="w-full md:w-max md:min-w-[100px] px-4 cursor-pointer bg-[#bf0000] text-white font-bold py-2 rounded hover:bg-[#a00000] shadow-sm transition"
                                >
                                    {{ form[manageMode].button_name }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <ConfirmModel
            v-model:open="confirmModelData.open"
            :title="confirmModelData.title"
            :content="confirmModelData.content"
            @confirm="confirmModelData.do"
        />
        <Toast ref="toast" />
    </div>
</template>

<script setup>
import { computed, onMounted, provide, ref, watch } from "vue";
import CategoryReader from "../../../components/CategoryReader.vue";
import ConfirmModel from "../../../components/ConfirmModel.vue";
import Toast from "../../../components/Toast.vue";
import { AuthStore } from "../../../store/auth";
import { useRoute } from "vue-router";
import { isNumber } from "element-plus/es/utils/types.mjs";

const manageMode = ref("create");
const route = useRoute();
const toast = ref(null);
const auth = AuthStore();
const httpHeaders = {
    headers: {
        Authorization: `${auth.token_type} ${auth.token}`,
    },
};

const fetchedCategories = ref([]);
const selectedCategory = ref(null);
const newCategoryTemplate = ref({
    name: "",
    sort_order: 0,
});
const newCategory = ref({
    name: "",
    sort_order: 0,
});
const activeNewCat = ref(false);
const confirmModelData = ref({
    open: false,
    title: "",
    content: "",
    do: null,
});
const form = computed(() => ({
    create: {
        title: "新增子類別",
        label_1: "當前節點",
        input_1_placeholder: selectedCategory?.value?.name || "尚未選擇節點",
        label_2: "類別名稱",
        input_2_placeholder: "例如：Android 手機",
        label_3: "排序權重",
        activeNewCat: true,
        button_name: "新增",
        button_action: () => AddChildCategory(),
    },
    update: {
        title: "更改類別",
        label_1: "更改類別名稱",
        input_1_placeholder: selectedCategory?.value?.name || "尚未選擇類別",
        label_2: "新類別名稱",
        input_2_placeholder: "如不更改名稱請保持空白",
        label_3: "排序權重",
        button_name: "更新",
        button_action: () => UpdateCategory(),
        current_sort_label: "更改類別當前位置",
        current_sort: selectedCategory?.value?.sort_order || 0,
    },
    remove: {
        title: "刪除類別",
        label_1: "刪除類別名稱",
        input_1_placeholder: selectedCategory?.value?.name || "尚未選擇類別",
        button_name: "刪除",
        button_action: () => RemoveCategory(),
    },
}));

provide("globalSelectedCategory", selectedCategory);

watch(
    () => route.query,
    (query) => {
        if (query.action) manageMode.value = query.action;
    },
);
onMounted(async () => {
    try {
        const res = await axios.get("/api/categories");
        fetchedCategories.value = res.data;
        if (route.query.action) manageMode.value = route.query.action;
    } catch (err) {
        console.log(err.response);
    }
});

const isAllFilled = () => {
    if (!selectedCategory.value) {
        toast.value.Show("請先選擇節點", true);
        return false;
    }
    if (newCategory.value.name.trim() === "") {
        toast.value.Show("請填寫類別名稱", true);
        return false;
    }
    return true;
};

const SettingConfirmModel = (title, content, todo) => {
    if (selectedCategory.value.id && selectedCategory.value.id !== null)
        newCategory.value.parent_id = selectedCategory.value.id;
    confirmModelData.value.title = title;
    confirmModelData.value.content = content;
    confirmModelData.value.do = todo;
    confirmModelData.value.open = true;
};

const AddChildCategory = () => {
    if (!isAllFilled()) return;
    SettingConfirmModel(
        "新增子類別確認",
        `確定要在類別【${selectedCategory.value.name}】下新增一個子類別【${newCategory.value.name}】嗎?`,
        () => HandleAddChildCategory(),
    );
};

const HandleAddChildCategory = async () => {
    try {
        const res = await axios.post(
            "/api/category/add_child",
            newCategory.value,
            httpHeaders,
        );
        toast.value.Show("新增子類別成功");
        fetchedCategories.value = res.data.allCat;
        if (activeNewCat.value) selectedCategory.value = res.data.newCat;
        newCategory.value = { ...newCategoryTemplate.value };
    } catch (err) {
        if (err.response.status === 422) {
            toast.value.Show(err.response.data.message.split("。")[0], true);
        }
        console.log(err.response);
    }
};

const SwitchToTopCat = () => {
    selectedCategory.value = {
        name: "頂層",
    };
};

const UpdateCategory = () => {
    if (!isNumber(newCategory.value.sort_order)) {
        toast.value.Show("排序權重必須為數字", true);
        return;
    }
    const nameIsSame = selectedCategory.value.name === newCategory.value.name;
    const sortOrderIsSame =
        selectedCategory.value.sort_order === newCategory.value.sort_order;
    if (
        (nameIsSame || newCategory.value.name.trim() === "") &&
        sortOrderIsSame
    ) {
        toast.value.Show("類別名稱以及排序權重都一樣，不需要更新", true);
        return;
    }
    let content = "";
    if (!nameIsSame && newCategory.value.name !== "")
        content += `確定要將類別名稱【${selectedCategory.value.name}】更改為【${newCategory.value.name}】嗎?`;
    if (!nameIsSame && !sortOrderIsSame) content += "\n";
    if (!sortOrderIsSame)
        content += `確定要將排序權重【${selectedCategory.value.sort_order}】更改為【${newCategory.value.sort_order}】嗎?`;
    SettingConfirmModel("更新類別確認", content, () => HandleUpdateCategory());
    newCategory.value.id = selectedCategory.value.id;
    newCategory.value.origin_sort_order = selectedCategory.value.sort_order;
};

const HandleUpdateCategory = async () => {
    console.log(newCategory.value);
    try {
        const res = await axios.post(
            "/api/category/update",
            newCategory.value,
            httpHeaders,
        );
        fetchedCategories.value = res.data.allCat;
        selectedCategory.value = res.data.updatedCat;
        newCategory.value = { ...newCategoryTemplate.value };
        toast.value.Show("更新類別成功");
    } catch (err) {
        if (err.response?.status === 404) {
            toast.value.Show(err.response.data, true);
        }
        console.log(err.response);
    }
};

const RemoveCategory = () => {
    SettingConfirmModel(
        "刪除類別確認",
        `確定要刪除【${selectedCategory.value.name}】嗎?\n一經操作無法復原`,
        () => HandleRemoveCategory(),
    );
};

const HandleRemoveCategory = async () => {
    try {
        const res = await axios.delete(
            `/api/category/delete/${selectedCategory.value.id}`,
            httpHeaders,
        );
        fetchedCategories.value = res.data.allCat;
        if (res.data.parentCat) {
            selectedCategory.value = res.data.parentCat;
        }
        toast.value.Show("刪除分類成功");
    } catch (err) {
        console.log(err.response);
    }
};
</script>
