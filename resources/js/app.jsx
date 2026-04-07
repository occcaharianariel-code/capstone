// import React from 'react'
// import { createInertiaApp } from '@inertiajs/react'
// import { createRoot } from 'react-dom/client'
// // import route from 'ziggy-js'

// createInertiaApp({
//     resolve: name => {
//         const pages = import.meta.glob('./Pages/**/*.jsx', { eager: true })
//         return pages[`./Pages/${name}.jsx`]
//     },
//     setup({ el, App, props }) {
//         createRoot(el).render(<App {...props} />)
//     },
// })

import React from "react";
import { createRoot } from "react-dom/client";
import { createInertiaApp } from "@inertiajs/react";
import { InertiaProgress } from "@inertiajs/progress";

createInertiaApp({
  resolve: name => import(`./Pages/${name}`),
  setup({ el, App, props }) {
    createRoot(el).render(<App {...props} />);
  },
});

InertiaProgress.init();