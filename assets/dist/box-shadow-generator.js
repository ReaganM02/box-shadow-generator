import { store } from "@wordpress/interactivity";
var state = store('BoxShadowGenerator', {
    state: {
        'headerHeight': '',
        loading: true
    },
    callbacks: {
        init: function () {
            var header = document.querySelector('.box-shadow-header');
            if (header) {
                state.headerHeight = "".concat(header.clientHeight, "px");
            }
            state.loading = false;
        }
    }
}).state;
