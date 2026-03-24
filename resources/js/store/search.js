import { defineStore } from 'pinia'

export const useSearchStore = defineStore('search', {
  // state: 存放資料的地方 (相當於 ref)
  state: () => ({
    searchKey: ''
  }),
  
  // actions: 修改資料的方法 (相當於 function)
  actions: {
    setSearchKey(val) {
      this.searchKey = val
    },
    getSearchKey()
    {
        return this.searchKey;
    },
    clearSearch() {
      this.searchKey = ''
    }
  }
})