import view from "../core/view.js";

export default function (props, ctx) {
    return view.render('components/rab', {
        data: props.data
    })
}