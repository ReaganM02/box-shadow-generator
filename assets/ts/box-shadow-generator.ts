import { store } from "@wordpress/interactivity";

const { state } = store('BoxShadowGenerator', {
  state: {
    'headerHeight': '',
    loading: true
  },
  callbacks: {
    init() {
      const header = document.querySelector<HTMLDivElement>('.box-shadow-header')
      if (header) {
        state.headerHeight = `${header.clientHeight}px`
      }
      state.loading = false
    }
  }
})