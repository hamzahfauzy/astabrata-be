import view from "../core/view.js";

export default function (props, ctx) {
    return view.render('components/pendapatan', {
        data: props.data
    })
}