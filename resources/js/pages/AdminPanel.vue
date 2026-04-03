<template>
    <div
        class="min-h-screen bg-[#F9F9F9] p-4 md:p-12 flex justify-center items-start"
    >
        <div
            class="w-full max-w-6xl grid grid-cols-1 md:grid-cols-12 bg-white shadow-lg rounded-lg border border-gray-200 overflow-hidden"
        >
            <aside
                class="col-span-1 md:col-span-3 border-b md:border-b-0 md:border-r border-gray-100 bg-white flex flex-col min-h-screen"
            >
                <div
                    class="p-6 border-b border-gray-50 flex items-center gap-2 bg-gray-50/50"
                >
                    <span class="text-lg font-bold text-[#333]">會員中心</span>
                </div>

                <nav
                    class="p-2 flex md:flex-col gap-1 overflow-x-auto md:overflow-x-visible"
                >
                    <div class="w-full" v-for="item in menuItems">
                        <button
                            @click="ToggleMenu(item.name)"
                            :class="
                                activeMenu === item.name
                                    ? 'bg-[#FDE8E8] text-[#BF0000]'
                                    : 'text-gray-600 hover:bg-gray-50'
                            "
                            class="w-full flex items-center justify-between px-4 py-3 rounded-md font-bold text-sm transition-all"
                        >
                            <span>{{ item.displayName }}</span>
                            <svg
                                :class="{
                                    'rotate-180': activeMenu === item.name,
                                }"
                                class="w-4 h-4 transition-transform duration-200"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"
                                ></path>
                            </svg>
                        </button>

                        <div
                            v-show="activeMenu === item.name"
                            class="flex flex-col mt-1 mb-2"
                        >
                            <router-link
                                :to="sub.link"
                                v-for="sub in item.subMenus"
                                class="pl-10 pr-4 py-2 text-sm text-gray-500 hover:text-[#BF0000] hover:bg-red-50/50 rounded-md transition"
                                >{{ sub.displayName }}</router-link
                            >
                        </div>
                    </div>
                </nav>
            </aside>

            <router-view></router-view>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref, watch } from "vue";
import { AuthStore } from "../store/auth";
import router from "../router";
import { useRoute } from "vue-router"; // 查路徑用

const auth = AuthStore();

const route = useRoute();

//#region 選單 aside 用

const menuItems = reactive([
    {
        name: "profile",
        displayName: "個人資料",
        subMenus: [{ displayName: "編輯基本資料", link: "profile" }],
    },
    {
        name: "orders",
        displayName: "我的訂單",
        subMenus: [
            { displayName: "全部訂單", link: "#" },
            { displayName: "購物車", link: "#" },
            { displayName: "待付款", link: "#" },
            { displayName: "已出貨", link: "#" },
        ],
    },
    {
        name: "seller",
        displayName: "賣家中心",
        subMenus: [
            { displayName: "商品刊登", link: "list_product" },
            { displayName: "商品管理", link: "#" },
            { displayName: "銷售報表", link: "#" },
        ],
    },
]);

const activeMenu = ref("profile"); // 預設展開個人資料
const ToggleMenu = (menuName) => {
    if (activeMenu.value === menuName) {
        activeMenu.value = "";
    } else {
        activeMenu.value = menuName;
    }
};
//#endregion

// const ActiveMenu = computed(() => {
//     const url = route.path.split("admin/");
//     return;
// });

//#region 判斷是否登入中
watch(
    () => auth.token,
    (newToken) => {
        if (!newToken) router.push("/login");
    },
    { immediate: true },
);

onMounted(() => {
    ReloadMenuHandle();
    if (auth.token === null) {
        router.push("/login");
    }
});

const ReloadMenuHandle = () => {
    const newPath = route.path.split("admin/")[1];
    menuItems.forEach((item) => {
        item.subMenus.forEach((sub) => {
            if (sub.link === newPath) {
                activeMenu.value = item.name;
                return;
            }
        });
    });
};
//#endregion
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
